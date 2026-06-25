<div class="card border-0 shadow-sm">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            <i class="fas fa-user-circle me-2"></i>

            My Account

        </h5>

    </div>

    <div class="list-group list-group-flush">

        <a href="{{ route('account.dashboard') }}"
            class="list-group-item list-group-item-action">

            <i class="fas fa-home me-2"></i>

            Dashboard

        </a>

        <a href="{{ route('account.orders') }}"
            class="list-group-item list-group-item-action">

            <i class="fas fa-shopping-bag me-2"></i>

            My Orders

        </a>

        <a href="{{ route('account.profile') }}"
            class="list-group-item list-group-item-action">

            <i class="fas fa-user me-2"></i>

            Profile

        </a>

        <a href="{{ route('account.address') }}"
            class="list-group-item list-group-item-action">

            <i class="fas fa-map-marker-alt me-2"></i>

            Address Information

        </a>

        <a href="{{ route('shipping.index') }}"
            class="list-group-item list-group-item-action">

            <i class="fas fa-truck me-2"></i>

            Shipping Address

        </a>

        <a href="{{ route('account.password') }}"
            class="list-group-item list-group-item-action">

            <i class="fas fa-lock me-2"></i>

            Change Password

        </a>

        <a href="#"
            class="list-group-item list-group-item-action text-danger">

            <i class="fas fa-sign-out-alt me-2"></i>

            Logout

        </a>

    </div>

</div>