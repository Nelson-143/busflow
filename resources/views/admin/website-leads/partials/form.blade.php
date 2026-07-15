<div class="card-body">
    <div class="row">
        <div class="col-md-6 form-group">
            <label>Name</label>
            <input name="name" value="{{ old('name', $lead?->name) }}" class="form-control">
            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 form-group">
            <label>Company</label>
            <input name="company" value="{{ old('company', $lead?->company) }}" class="form-control">
            @error('company')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $lead?->email) }}" class="form-control" required>
            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 form-group">
            <label>Phone</label>
            <input name="phone" value="{{ old('phone', $lead?->phone) }}" class="form-control">
            @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 form-group">
            <label>Source</label>
            <input name="source" value="{{ old('source', $lead?->source ?? 'manual') }}" class="form-control" required>
            @error('source')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(old('status', $lead?->status ?? 'new') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 form-group">
            <label>Message</label>
            <textarea name="message" rows="5" class="form-control">{{ old('message', $lead?->message) }}</textarea>
            @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 form-group">
            <label>Admin notes</label>
            <textarea name="admin_notes" rows="4" class="form-control">{{ old('admin_notes', $lead?->admin_notes) }}</textarea>
            @error('admin_notes')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
    </div>
</div>
