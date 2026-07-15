@extends('layouts.tabler')
@section('title' , 'Approve Purchase')

@section('content')
<div class="page-body">
    @if(!isset($purchases) || count($purchases) == 0)
        <x-empty
            title="No approved purchases found"
            message="Try adjusting your search or filter to find what you're looking for."
            button_label="{{ __('Add your first Purchase') }}"
            button_route="{{ route('purchases.create') }}"
        />
    @else
        <div class="container-xl">
            <div class="card">
                <div class="card-header">
                    <div>
                        <h3 class="card-title">
                            {{ __('Purchases: ') }}
                            <span class="btn btn-success btn-sm text-uppercase">{{ __('Approved') }}</span>
                        </h3>
                    </div>

                    <div class="card-actions">
                        <a href="{{ route('purchases.create') }}" class="btn btn-icon btn-outline-success">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5l0 14" />
                                <path d="M5 12l14 0" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col" class="text-center">No.</th>
                                <th scope="col" class="text-center">{{ __('Purchase') }}</th>
                                <th scope="col" class="text-center">{{ __('Supplier') }}</th>
                                <th scope="col" class="text-center">{{ __('Date') }}</th>
                                <th scope="col" class="text-center">{{ __('Total') }}</th>
                                <th scope="col" class="text-center">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchases as $purchase)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ $purchase->purchase_no }}</td>
                                <td class="text-center">{{ $purchase->supplier->name }}</td>
                                <td class="text-center">{{ $purchase->created_at->format('d-m-Y') }}</td>
                                <td class="text-center"> {{ auth()->user()->account->currency }}{{ ($purchase->total_amount) }}</td>
                                <td class="text-center">

                                    <a href="{{ route('purchases.show', $purchase->uuid) }}" class="btn btn-icon btn-outline-info">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('purchases.delete', $purchase->uuid) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon btn-outline-danger"
                                            onclick="return confirm('Delete this approved purchase? Stock received in this purchase will be removed.')">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-trash" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 7l16 0" />
                                                <path d="M10 11l0 6" />
                                                <path d="M14 11l0 6" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{--- Add any footer content here ---}}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
