<x-app-layout>
    <div class="container-fluid flex-grow-1 container-p-y px-0">
        <div class="row">
            <div class="col-lg-4 col-md-12 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{ asset('dash/assets/img/trade.png') }}" alt="Credit Card" class="rounded">
                            </div>

                        </div>
                        <span class="d-block mb-1 fw-medium text-uppercase" style="font-size: 12px;">Balance</span>
                        <h3 class="card-title mb-2 fw-bold" style="font-size: 24px;">
                            ${{ auth()->user()->balance / 100 }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{ asset('dash/assets/img/deposit.png') }}" alt="chart success"
                                    class="rounded">
                            </div>

                        </div>
                        <span class="fw-medium d-block mb-1 text-uppercase" style="font-size: 12px;">Total Debit</span>
                        <h3 class="card-title mb-2 fw-bold" style="font-size: 24px;">
                            ${{ auth()->user()->total_withdrawn / 100 }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="{{ asset('dash/assets/img/earning.png') }}" alt="Credit Card" class="rounded">
                            </div>
                        </div>
                        <span class="fw-medium d-block mb-1 text-uppercase" style="font-size: 12px;">Total Credit</span>
                        <h3 class="card-title text-nowrap mb-2 fw-bold" style="font-size: 24px;">
                            ${{ auth()->user()->total_deposited / 100 }}</h3>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header text-uppercase" style="font-size: 12px;">
                        Recent Transactions
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Date</th>
                                    <th scope="col">Reference</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Description</th>
                                </tr>
                            </thead>
                            <tbody class="text-capitalize">
                                @if ($transactions->isNotEmpty())
                                    @foreach ($transactions as $transaction)
                                        <tr onclick="window.location.href='/transactions/{{ $transaction->hash }}'"
                                            style="cursor:pointer;">
                                            <td style="font-size: 13px;">{{ $transaction->created_at }}</td>
                                            <td style="font-size: 13px;">{{ $transaction->hash }}</td>
                                            @if ($transaction instanceof \App\Models\Deposit)
                                                <td style="font-size: 13px;">Deposit</td>
                                            @else
                                                <td style="font-size: 13px;">{{ $transaction->transaction_type }}</td>
                                            @endif
                                            <td style="font-size: 13px;">${{ $transaction->amount / 100 }}</td>
                                            <td style="font-size: 13px;">
                                                @if ($transaction instanceof \App\Models\Deposit)
                                                    @if ($transaction->confirmation_status === 'pending')
                                                        <div class="badge small bg-danger">
                                                            {{ $transaction->confirmation_status }}
                                                        </div>
                                                    @endif
                                                    @if ($transaction->confirmation_status === 'confirmed')
                                                        <div class="badge small bg-success">
                                                            {{ $transaction->confirmation_status }}
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="badge small bg-success">
                                                        {{ $transaction->status }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td style="font-size: 13px;">{{ $transaction->description }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center" style="font-size: 13px;">No transactions
                                            yet</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
