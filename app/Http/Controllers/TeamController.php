<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use App\Models\EmailVerification;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\auth\VerifyEmail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;
use App\Services\UserInvitationService;

class TeamController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']); // Ensure authentication
    }

    /**
     * Display the team management page (list users & manage them).
     */
    public function index()
    {
        // Fetch users for the logged-in user's account
        $accountId = auth()->user()->account_id;
        $users = User::with('roles')
            ->where('account_id', $accountId) // Filter by account_id
            ->get();

        // Fetch roles for the logged-in user's account (if roles are scoped to accounts)
        $roles = Role::all(); // If roles are global, fetch all roles

        return view('admin.team.index', compact('users', 'roles'));
    }

    /**
     * Store or update a user (handles both create & update).
     */
    public function storeOrUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $request->user_id,
            'password' => 'nullable|string|min:6',
            'role'     => 'required|exists:roles,name',
        ]);

        // Get the logged-in user's account_id
        $accountId = auth()->user()->account_id;

        // If updating an existing user
        if ($request->user_id) {
            $user = User::where('account_id', $accountId)
                ->findOrFail($request->user_id);

            $user->update([
                'name'  => $validated['name'],
                'email' => $validated['email'],
            ]);

            if ($request->filled('password')) {
                $user->update(['password' => Hash::make($validated['password'])]);
            }

            $user->syncRoles([$validated['role']]);

            return response()->json([
                'success' => 'User updated successfully.',
                'reload'  => true,
            ]);
        }

        // If creating a new user
        $user = User::create([
            'uuid'       => Str::uuid(),
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make(Str::random(64)),
            'account_id' => $accountId,
        ]);

        $user->assignRole($validated['role']);
        app(UserInvitationService::class)->send($user);

        return response()->json([
            'success' => 'User created successfully. An invitation email has been sent.',
            'reload'  => true,
        ]);
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        // Ensure the user belongs to the same account
        if ($user->account_id !== auth()->user()->account_id) {
            abort(403, 'Unauthorized action.');
        }

        $user->delete();

        if (request()->ajax()) {
            return response()->json(['success' => 'User deleted successfully.']);
        }

        return redirect()->route('admin.team.index')->with('success', 'User deleted successfully.');
    }
}
