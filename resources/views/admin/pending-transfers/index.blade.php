<x-admin>
    <div class="container-fluid">
        <div class="row">
      
          <x-admin-navbar></x-admin-navbar>
      
          <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">
            @if (session('message'))
              <div class="alert alert-info alert-dismissible show" role="alert">
                <strong>{{ session('message') }}</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif

            <h1 class="sub-header">
              <div class="btn-group pull-right" role="group" aria-label="Basic example">
              <button type="button" class="btn btn-primary">Print</button>
              <button type="button" class="btn btn-primary">Export</button>
            </div>
              Pending Transfers
            </h1>
            <div class="table-responsive">
              <table class="table table-hover table-bordered">
                <thead class="thead-dark">
                  <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Invoice</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($pending_transfers as $transfer)
                    <tr>
                      <td>#</td>
                      <td>{{ $transfer->user->fullname }}</td>
                      <td>${{ $transfer->amount / 100 }}</td>
                      <td>Bank Transfer</td>
                      <td>{{ $transfer->hash }}</td>
                      <td>{{ $transfer->description }}</td>
                      <td>{{ $transfer->status }}</td>
                      <td>{{ $transfer->created_at }}</td>
                      <td style="white-space: nowrap">
                        <a href="/admin/transfers/details?id={{ $transfer->id }}" class="btn btn-sm btn-success" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit transfer">
                          <span class="fas fa-pen"></span>
                        </a>
                        <form action="/admin/transfers/approve?id={{ $transfer->id }}" method="POST" style="display: inline">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-warning" data-toggle="tooltip" data-placement="top" title="" data-original-title="Approve transfer" onclick="return confirm('Approve this transfer?')">
                            <span class="fas fa-check"></span>
                          </button>
                        </form>
                        <form action="/admin/transfers/decline?id={{ $transfer->id }}" method="POST" style="display: inline">
                          @csrf
                          <button type="submit" class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top" title="" data-original-title="Decline transfer" onclick="return confirm('Decline this transfer?')">
                            <span class="fas fa-times"></span>
                          </button>
                        </form>
                      </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
      
          </div>
      
      
      
      </div>
      </div>
</x-admin>
