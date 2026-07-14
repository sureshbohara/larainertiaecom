<header class="top-header">
  <nav class="navbar navbar-expand">
    <div class="mobile-toggle-icon d-xl-none" aria-label="Toggle Menu">
      <i class="bi bi-list"></i>
    </div>

    <div class="top-navbar-right ms-3 ms-auto">
      <ul class="navbar-nav align-items-center">



        <li class="nav-item">
          <a id="darkModeButton" class="nav-link" href="javascript:void(0);">
            <div class="user-setting d-flex align-items-center gap-1">
              <img id="moonIcon" src="{{ asset('default/moon_light.png') }}" class="user-img" alt="Toggle Theme">
              <div class="user-name d-none d-sm-block">Light</div>
            </div>
          </a>
        </li>


        <li class="nav-item">
          <a class="nav-link" href="" target="_blank">
            <div class="user-setting d-flex align-items-center gap-1">
              <img src="{{ asset('default/website.png') }}" class="user-img" alt="View Website">
              <div class="user-name d-none d-sm-block">View Website</div>
            </div>
          </a>
        </li>


        <li class="nav-item">
          <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#offerMailModal">
            <div class="user-setting d-flex align-items-center gap-1">
              <img src="{{ asset('default/fire.png') }}" class="user-img" alt="Send Mail">
              <div class="user-name d-none d-sm-block">Offer Mail</div>
            </div>
          </a>
        </li>



        <li class="nav-item dropdown dropdown-large">
          <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
            <div class="user-setting d-flex align-items-center gap-1">
              <img src="{{ Auth::guard('admin')->user()->image_url }}" class="user-img" alt="User Image">
              <div class="user-name d-none d-sm-block">{{ Auth::guard('admin')->user()->name }}</div>
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">

            <li>
              <a class="dropdown-item" href="">
                <div class="d-flex align-items-center">
                  <img src="{{ Auth::guard('admin')->user()->image_url }}" alt="User Profile" class="rounded-circle" width="60" height="60">
                  <div class="ms-3">
                    <h6 class="mb-0 dropdown-user-name">{{ Auth::guard('admin')->user()->name }}</h6>
                    <small class="mb-0 dropdown-user-designation text-secondary">{{ Auth::guard('admin')->user()->role->name }}</small>
                  </div>
                </div>
              </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item" href="{{ route('admin.profile.update') }}">
                <div class="d-flex align-items-center">
                  <div class="setting-icon"><i class="bi bi-person-fill"></i></div>
                  <div class="setting-text ms-3"><span>Update Profile</span></div>
                </div>
              </a>
            </li>

            <li>
              <a class="dropdown-item" href="{{route('admin.password.update')}}">
                <div class="d-flex align-items-center">
                  <div class="setting-icon"><i class="bi bi-lock"></i></div>
                  <div class="setting-text ms-3"><span>Change Password</span></div>
                </div>
              </a>
            </li>

            <hr class="dropdown-divider">

            <li>
              <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item" style="color: #4f8f4f;">
                  <div class="d-flex align-items-center">
                    <div class="setting-icon"><i class="bi bi-lock-fill"></i></div>
                    <div class="setting-text ms-3"><span>Logout</span></div>
                  </div>
                </button>
              </form>
            </li>


            <li><hr class="dropdown-divider"></li>

            <!-- Account Delete Link -->
            <li>
              <form id="delete-account-form" action="{{ route('admin.account.delete') }}" method="POST">
                @csrf
                @method('DELETE')
                <a class="dropdown-item" href="#" onclick="confirmDelete(event, 'delete-account-form')">
                  <div class="d-flex align-items-center">
                    <div class="setting-icon"><i class="bi bi-trash"></i></div>
                    <div class="setting-text ms-3"><span>Account Delete</span></div>
                  </div>
                </a>
              </form>
            </li>


          </ul>
        </li>

  
        <li class="nav-item dropdown dropdown-large">
          <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" data-bs-toggle="dropdown">
            <div class="messages position-relative">
              @if(isset($pendingOrders) && $pendingOrders->count() > 0)
              <span class="notify-badge">{{ $pendingOrders->count() }}</span>
              @endif
              <i class="bi bi-bag-check"></i> 
            </div>
          </a>

          <div class="dropdown-menu dropdown-menu-end p-0" style="min-width: 320px;">
            <div class="p-3 border-bottom bg-light">
              <h6 class="mb-0 fw-bold">New Pending Orders</h6>
            </div>

            <div class="header-message-list p-2" style="max-height: 350px; overflow-y: auto;">
              @if(isset($pendingOrders) && $pendingOrders->count() > 0)
              @foreach($pendingOrders as $order)
              <a class="dropdown-item p-2 mb-2 border rounded bg-white text-decoration-none" href="{{ route('admin.orders.index') }}">
                <div class="d-flex align-items-start">
                  <div class="flex-grow-1">
                    <h6 class="mb-1 fw-bold text-dark" style="font-size: 14px;">
                      Order #{{ $order->order_number }}
                    </h6>
                    <small class="text-secondary d-block mb-1">
                      <i class="bi bi-person"></i> {{ $order->shipping_name }}
                    </small>
                    <small class="d-flex justify-content-between align-items-center">
                      <span class="fw-bold text-success">${{ number_format($order->total, 2) }}</span>
                      <span class="text-muted" style="font-size: 11px;">{{ $order->created_at->diffForHumans() }}</span>
                    </small>
                  </div>
                </div>
              </a>
              @endforeach

              @else
              <div class="text-center text-muted py-4">
                <i class="bi bi-check-circle" style="font-size: 30px;"></i>
                <p class="mb-0 mt-2 small">No new pending orders</p>
              </div>
              @endif
            </div>

            <div class="p-2 border-top bg-light">
              <a class="dropdown-item text-center fw-bold text-primary" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">
                View All Pending Orders
              </a>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </nav>
</header>


<div class="modal fade" id="offerMailModal" tabindex="-1" aria-labelledby="offerMailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="offerMailModalLabel">Send Offer Mail to Customers</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="mailForm" method="POST">@csrf
        <div class="modal-body">

          <!-- Email Subject -->
          <div class="mb-3">
            <label class="form-label">Email Subject</label>
            <input type="text" name="subject" class="form-control" placeholder="Enter email subject, e.g., 'Exclusive Flash Sale!'" value="Flash Sale Alert! Don’t Miss Amazing Deals Today 🎉" required>
            <small class="text-danger">This will appear as the subject line in customer inboxes.</small>
          </div>

          <!-- Email Body -->
          <div class="mb-3">
            <label class="form-label">Email Body</label>
            <textarea name="body" class="form-control" rows="5" placeholder="Write your email content here. You can include greetings, offers, and call-to-action links." required>Exciting news! Our exclusive flash sale is live for a limited time. Grab your favorite products at unbeatable prices before they run out.</textarea>
            <small class="text-danger">Use HTML or plain text. Example: 'Hello, check out our latest offers!' </small>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Send Email</button>
        </div>
      </form>

    </div>
  </div>
</div>


