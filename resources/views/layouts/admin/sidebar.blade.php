<aside class="sidebar-wrapper" data-simplebar="true">
  <div class="sidebar-header">
    <div><img src="{{ $setting->logo ? asset('storage/' . $setting->logo) : asset('default/noimage.png') }}" class="logo-icon" alt="Logo"></div>
    <div><h4 class="logo-text">System Name</h4></div>
    <div class="toggle-icon ms-auto"><i class="bi bi-chevron-double-left"></i></div>
  </div>

  <ul class="metismenu" id="menu">

    <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
      <a href="{{ route('admin.dashboard') }}">
        <div class="parent-icon"><i class="bi bi-speedometer2"></i></div>
        <div class="menu-title">Main Dashboard</div>
      </a>
    </li>
    
    <li class="{{ request()->routeIs('admin.orders.*') ? 'mm-active' : '' }}">
      <a href="{{ route('admin.orders.index') }}">
        <div class="parent-icon"><i class="bi bi-bag-check"></i></div>
        <div class="menu-title">Manage Orders</div>
      </a>
    </li>

    @canany(['read-brand', 'read-category', 'read-attributes', 'read-product'])
    <li class="menu-label"> Products</li>
    <li class="{{ request()->routeIs([
      'admin.brand.index', 'admin.category.index', 'admin.attributes.index',
      'admin.products.index', 'admin.products.stock.out','admin.flash.sales','admin.products.free.promotion','admin.products.review'
      ]) ? 'mm-active' : '' }}">
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-box-seam"></i></div>
        <div class="menu-title">Manage Products</div>
      </a>
      <ul>
        @can('read-brand')
        <li class="{{ request()->routeIs('admin.brand.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.brand.index') }}"><i class="bi bi-tag"></i> Manage Brand</a>
        </li>
        @endcan
        @can('read-category')
        <li class="{{ request()->routeIs('admin.category.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.category.index') }}"><i class="bi bi-folder"></i> Manage Category</a>
        </li>
        @endcan

        @can('read-product')
        <li class="{{ request()->routeIs('admin.products.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.products.index') }}"><i class="bi bi-box"></i> Manage Product</a>
        </li>
        <li class="{{ request()->routeIs('admin.products.stock.out') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.products.stock.out') }}"><i class="bi bi-bag-x"></i> Stock Out Products</a>
        </li>
        <li class="{{ request()->routeIs('admin.flash.sales') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.flash.sales') }}"><i class="bi bi-lightning-charge"></i> Flash Sales</a>
        </li>
        <li class="{{ request()->routeIs('admin.products.free.promotion') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.products.free.promotion') }}"><i class="bi bi-gift"></i> Free Products</a>
        </li>
        <li class="{{ request()->routeIs('admin.products.review') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.products.review') }}"><i class="bi bi-star"></i> Products Review</a>
        </li>
        @endcan
      </ul>
    </li>
    @endcanany

    @canany(['read-coupon', 'read-shipping', 'read-tax'])
    <li class="menu-label"> Ecommerce</li>
    <li class="{{ request()->routeIs(['admin.coupon.index', 'admin.shipping.index', 'admin.tax.index']) ? 'mm-active' : '' }}">
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-shop"></i></div>
        <div class="menu-title">Manage Ecommerce</div>
      </a>
      <ul>
        @can('read-coupon')
        <li class="{{ request()->routeIs('admin.coupon.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.coupon.index') }}"><i class="bi bi-ticket-perforated"></i> Manage Coupons</a>
        </li>
        @endcan
        @can('read-shipping')
        <li class="{{ request()->routeIs('admin.shipping.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.shipping.index') }}"><i class="bi bi-truck"></i> Manage Shipping</a>
        </li>
        @endcan
        @can('read-tax')
        <li class="{{ request()->routeIs('admin.tax.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.tax.index') }}"><i class="bi bi-percent"></i> Manage Taxes</a>
        </li>
        @endcan
      </ul>
    </li>
    @endcanany

    @canany(['read-banner', 'read-faqs', 'read-gallery', 'read-review','read-page'])
    <li class="menu-label"> Content</li>
    <li class="{{ request()->routeIs(['admin.banner.index', 'admin.faqs.index', 'admin.gallery.index', 'admin.review.index', 'admin.page.index']) ? 'mm-active' : '' }}">
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-window-desktop"></i></div>
        <div class="menu-title">Manage Website</div>
      </a>
      <ul>
        @can('read-banner')
        <li class="{{ request()->routeIs('admin.banner.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.banner.index') }}"><i class="bi bi-card-image"></i> Manage Banner</a>
        </li>
        @endcan
        @can('read-faqs')
        <li class="{{ request()->routeIs('admin.faqs.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.faqs.index') }}"><i class="bi bi-question-circle"></i> Manage FAQs</a>
        </li>
        @endcan
        @can('read-gallery')
        <li class="{{ request()->routeIs('admin.gallery.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.gallery.index') }}"><i class="bi bi-images"></i> Manage Gallery</a>
        </li>
        @endcan
        @can('read-review')
        <li class="{{ request()->routeIs('admin.review.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.review.index') }}"><i class="bi bi-chat-square-quote"></i> Manage Reviews</a>
        </li>
        @endcan
        @can('read-page')
        <li class="{{ request()->routeIs('admin.page.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.page.index') }}"><i class="bi bi-file-earmark-richtext"></i> Manage Page</a>
        </li>
        @endcan
      </ul>
    </li>
    @endcanany

    @can('read-setting')
    <li class="{{ request()->segment(3) == 'process' && request()->routeIs('admin.settings.show') ? 'mm-active' : '' }}">
      <a href="{{ route('admin.settings.show', 'process') }}">
        <div class="parent-icon"><i class="bi bi-arrow-repeat"></i></div>
        <div class="menu-title"> Why Shop With </div>
      </a>
    </li>
    @endcan



    <li class="menu-label">Marketing</li>
    <li class="{{ request()->routeIs('admin.marketing.*') ? 'mm-active' : '' }}">
      <a href="{{ route('admin.marketing.index') }}">
        <div class="parent-icon"><i class="bi bi-megaphone"></i></div> 
        <div class="menu-title">Email Marketing</div>
      </a>
    </li>

    @canany(['read-user', 'read-permission'])
    <li class="menu-label">Administration</li>
    <li class="{{ request()->routeIs(['admin.users.index', 'admin.permission.index', 'admin.users.activities']) ? 'mm-active' : '' }}">
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-people"></i></div> 
        <div class="menu-title">System Users</div>
      </a>
      <ul>
        @can('read-user')
        <li class="{{ request()->routeIs('admin.users.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.users.index') }}"><i class="bi bi-person"></i> User List</a>
        </li>
        @endcan
        @can('read-permission')
        <li class="{{ request()->routeIs('admin.permission.index') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.permission.index') }}"><i class="bi bi-shield-lock"></i> Permissions</a>
        </li>
        @endcan
        @can('read-user')
        <li class="{{ request()->routeIs('admin.users.activities') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.users.activities') }}"><i class="bi bi-clock-history"></i> User Activities</a> 
        </li>
        @endcan
      </ul>
    </li>
    @endcanany

    @canany(['read-setting', 'update-setting'])
    <li class="menu-label">System Settings</li>
    <li class="{{ in_array(request()->segment(3), [
      'general', 'media', 'seo', 'smtp', 'google', 'information', 'activation',
      'custom-style', 'custom-js', 'custom-html'
      ]) || request()->routeIs('admin.site.health') ? 'mm-active' : '' }}">
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-gear"></i></div>
        <div class="menu-title">Settings</div>
      </a>
      <ul>
        @can('read-setting')
        <li class="{{ request()->segment(3) == 'general' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'general') }}"><i class="bi bi-sliders"></i> General</a> 
        </li>
        <li class="{{ request()->segment(3) == 'media' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'media') }}"><i class="bi bi-hdd-network"></i> Media</a>
        </li>
        <li class="{{ request()->segment(3) == 'seo' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'seo') }}"><i class="bi bi-search"></i> SEO</a>
        </li>
        <li class="{{ request()->segment(3) == 'smtp' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'smtp') }}"><i class="bi bi-envelope-gear"></i> SMTP</a>
        </li>
        <li class="{{ request()->segment(3) == 'google' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'google') }}"><i class="bi bi-google"></i> Google</a>
        </li>
        <li class="{{ request()->segment(3) == 'information' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'information') }}"><i class="bi bi-info-circle"></i> Information</a>
        </li>
        <li class="{{ request()->segment(3) == 'activation' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'activation') }}"><i class="bi bi-toggle-on"></i> Activations</a>
        </li>
        <li class="{{ request()->routeIs('admin.site.health') ? 'mm-active' : '' }}">
          <a href="{{ route('admin.site.health') }}"><i class="bi bi-heart-pulse"></i> Site Health</a>
        </li>
        @endcan
      </ul>
    </li>
    @endcanany

    @can('update-setting')
    <li class="menu-label">Developer</li>
    <li class="{{ in_array(request()->segment(3), ['custom-style', 'custom-js', 'custom-html']) ? 'mm-active' : '' }}">
      <a href="javascript:;" class="has-arrow">
        <div class="parent-icon"><i class="bi bi-code-slash"></i></div>
        <div class="menu-title">Custom Code</div>
      </a>
      <ul>
        <li class="{{ request()->segment(3) == 'custom-style' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'custom-style') }}"><i class="bi bi-filetype-css"></i> Custom CSS</a>
        </li>
        <li class="{{ request()->segment(3) == 'custom-js' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'custom-js') }}"><i class="bi bi-filetype-js"></i> Custom JS</a>
        </li>
        <li class="{{ request()->segment(3) == 'custom-html' ? 'mm-active' : '' }}">
          <a href="{{ route('admin.settings.show', 'custom-html') }}"><i class="bi bi-filetype-html"></i> Custom HTML</a>
        </li>
      </ul>
    </li>
    @endcan
    
  </ul>
</aside>