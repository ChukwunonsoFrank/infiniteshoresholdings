<x-admin>
    <div class="container-fluid">
        <div class="row">

            <x-admin-navbar></x-admin-navbar>

            <div class="col-sm-9 col-sm-offset-3 col-md-10 col-md-offset-2 main">

                <h1 class="sub-header">
                    <div class="btn-group pull-right" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-primary">Print</button>
                        <button type="button" class="btn btn-primary">Export</button>
                    </div>
                    Users
                </h1>
                @if (session('message'))
                    <div class="alert alert-success alert-dismissible show" role="alert">
                        <strong>{{ session('message') }}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                <div class="table-responsive" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table class="table table-hover table-bordered" style="min-width: 1200px; white-space: nowrap;">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Balance</th>
                                <th>Email</th>
                                <th>Account Number</th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>#</td>
                                    <td>{{ $user->fullname }}</td>
                                    <td>${{ $user->balance / 100 }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->account_number }}</td>
                                    <td style="width: 50px;">
                                        <a href="/admin/users/debit-or-credit?id={{ $user->id }}"
                                            class="btn btn-sm btn-warning">
                                            Debit/Credit
                                        </a>
                                    </td>
                                    <td style="width: 100px">
                                        <a href="/admin/users/details?id={{ $user->id }}"
                                            class="btn btn-sm btn-success" data-toggle="tooltip" data-placement="top"
                                            title="" data-original-title="Edit user">
                                            <span class="fas fa-pen"></span>
                                        </a>
                                        <a href="/admin/users/delete?id={{ $user->id }}"
                                            class="btn btn-sm btn-danger" data-toggle="tooltip" data-placement="top"
                                            title="" onclick="return confirm('Are you sure?')"
                                            data-original-title="Delete user">
                                            <span class="fas fa-trash"></span>
                                        </a>
                                    </td>
                                    <td>
                                        @if ($user->restricted)
                                            <a href="/admin/users/suspend?id={{ $user->id }}"
                                                class="btn btn-sm btn-success">
                                                Enable Transfers
                                            </a>
                                        @else
                                            <a href="/admin/users/suspend?id={{ $user->id }}"
                                                class="btn btn-sm btn-danger">
                                                Disable Transfers
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($user->on_hold)
                                            <a href="/admin/users/onhold?id={{ $user->id }}"
                                                class="btn btn-sm btn-success">
                                                Remove Hold
                                            </a>
                                        @else
                                            <a href="/admin/users/onhold?id={{ $user->id }}"
                                                class="btn btn-sm btn-danger">
                                                Place On Hold
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($user->otp_disabled)
                                            <a href="/admin/users/toggleotp?id={{ $user->id }}"
                                                class="btn btn-sm btn-success">
                                                Enable OTP
                                            </a>
                                        @else
                                            <a href="/admin/users/toggleotp?id={{ $user->id }}"
                                                class="btn btn-sm btn-danger">
                                                Disable OTP
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($user->imf_tax_codes_disabled)
                                            <a href="/admin/users/togglecodes?id={{ $user->id }}"
                                                class="btn btn-sm btn-success">
                                                Enable IMF/Tax Code
                                            </a>
                                        @else
                                            <a href="/admin/users/togglecodes?id={{ $user->id }}"
                                                class="btn btn-sm btn-danger">
                                                Disable IMF/Tax Code
                                            </a>
                                        @endif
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
