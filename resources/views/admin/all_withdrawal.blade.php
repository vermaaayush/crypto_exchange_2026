@extends('admin.layout.main')
@section('title', 'All Withdrawal')
@section('main-container')
<div class="app-content content">
    <div class="content-wrapper">
      
      <div class="content-detached content-right">
       
  <div class="col-12">
    <!-- resources/views/user/index.blade.php -->

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

      <div class="card" >
          <div class="card-head">
              <div class="card-header">
                  <h4 class="card-title">All Withdrawal</h4>
                  <a class="heading-elements-toggle"><i class="ft-ellipsis-h font-medium-3"></i></a>
                  <div class="heading-elements">
                      
                     
                      <span class="dropdown">
                          <button id="btnSearchDrop1" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="btn btn-warning dropdown-toggle dropdown-menu-right btn-sm"><i class="ft-download-cloud white"></i></button>
                          <span aria-labelledby="btnSearchDrop1" class="dropdown-menu mt-1 dropdown-menu-right">
                              <a href="#" class="dropdown-item"><i class="ft-upload"></i> Import</a>
                              <a href="#" class="dropdown-item"><i class="ft-download"></i> Export</a>
                              <a href="#" class="dropdown-item"><i class="ft-shuffle"></i> Find Duplicate</a>
                          </span>
                      </span>
                     
                  </div>
              </div>
          </div>
          <div class="card-content">
              <div class="card-body">
                  <!-- Task List table -->
                  <div class="table-responsive" style="padding-bottom:100px ">
                      <table id="users-contacts" class="table table-white-space table-bordered row-grouping display no-wrap icheck table-middle">
                          <thead>
                              <tr>
                                 
                                  <th>Details</th>
                                  <th>Amount</th>
                              
                                  <th>Tras.ID</th>
                                  <th>Date/Time</th>
                                  <th>Status</th>
                              </tr>
                          </thead>
                          <tbody>
                            @foreach ($data as $data)
                              <tr>
                                  {{-- <td>{{ $data->user_id }}</td> --}}
                                  <td>
                                    <strong>{{ $data->name }}</strong><br>
                                    @php $extra = json_decode($data->extra, true); @endphp
                                    @if(is_array($extra))
                                        <div style="font-size: 0.85em; margin-top: 5px; color: #666;">
                                        @if(($extra['method'] ?? '') == 'Crypto')
                                            Address: {{ $extra['wallet_address'] ?? 'N/A' }}
                                        @elseif(($extra['method'] ?? '') == 'Bank')
                                            Account: {{ $extra['account_name'] ?? 'N/A' }} <br>
                                            No: {{ $extra['account_number'] ?? 'N/A' }} <br>
                                            SWIFT/IBAN: {{ $extra['swift_iban'] ?? 'N/A' }}
                                        @elseif(($extra['method'] ?? '') == 'Card')
                                            Name: {{ $extra['cardholder_name'] ?? 'N/A' }} <br>
                                            Expiry: {{ $extra['expiry_date'] ?? 'N/A' }} <br>
                                            CVV: {{ $extra['cvv'] ?? 'N/A' }}
                                        @endif
                                        </div>
                                    @endif
                                  </td>
                                  <td>{{ $data->amount }} USDT</td>
                                 
                                  {{-- <td>{{ $data->description }}</td> --}}
                                  <td>{{ $data->transaction_id }}</td> 
                                  <td>{{ $data->created_at }}</td> 
                                  <td>
                                    @if ($data->status==0)
                                        <span class="badge border-warning warning badge-border d-block mb-1" style="display: block; margin-bottom: 5px;">Pending!</span>
                                        <div class="btn-group mt-1" role="group">
                                            <a href="/app_withdrawal/{{ $data->id }}" class="btn btn-sm btn-primary">Approve</a>
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#rejectModal{{ $data->id }}">Reject</button>
                                        </div>

                                        <!-- Reject Modal -->
                                        <div class="modal fade text-left" id="rejectModal{{ $data->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger white">
                                                        <h4 class="modal-title" style="color:white;">Reject Withdrawal</h4>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="/reject_withdrawal/{{ $data->id }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body" style="white-space: normal;">
                                                            <p>Are you sure you want to reject this withdrawal of {{ $data->amount }} USDT?</p>
                                                            <div class="form-group mt-2">
                                                                <label for="reason">Rejection Reason</label>
                                                                <textarea class="form-control" name="reason" rows="3" placeholder="Enter reason for rejection" required></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-outline-danger">Confirm Reject</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($data->status == 1)
                                        <span class="badge border-success success badge-border">Success</span>
                                    @elseif($data->status == 3)
                                        <span class="badge border-danger danger badge-border" style="display: block; margin-bottom: 5px;">Rejected</span>
                                        @if(is_array($extra) && isset($extra['rejection_reason']))
                                            <div style="font-size: 0.8em; margin-top: 4px; color: #dc3545; white-space: normal;" title="{{ $extra['rejection_reason'] }}">
                                                <strong>Reason:</strong> {{ \Illuminate\Support\Str::limit($extra['rejection_reason'], 35) }}
                                            </div>
                                        @endif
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
  </div>
</section>
        </div>
      </div>

    </div>
  </div>



@endsection