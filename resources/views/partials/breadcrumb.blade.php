<section class="hero-breadcrumb">
  <div class="container">
    <nav class="breadcrumb-nav" aria-label="breadcrumb">
      <ul class="breadcrumb-list">
        @foreach($breadcrumb_items as $item)
          <li class="{{ $loop->last ? 'active' : '' }}" @if($loop->last) aria-current="page" @endif>
            
            @if(!empty($item['url']) && !$loop->last)
              <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
              <span class="breadcrumb-separator" aria-hidden="true">></span>
            @else
              {{ $item['title'] }}
            @endif
            
          </li>
        @endforeach
      </ul>
    </nav>
  </div>
</section>

<style>
.hero-breadcrumb {
  background-color: #f8f9fa;
  padding: 15px 0;
}
.breadcrumb-nav {
  display: flex;
  justify-content: flex-start;
}
.breadcrumb-list {
  list-style: none;
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  padding: 0;
  margin: 0;
}
.breadcrumb-list li {
  font-size: 14px;
  color: var(--text-primary);
}
.breadcrumb-list li a {
  color: var(--text-primary);
  text-decoration: none;
  transition: color 0.3s;
}
.breadcrumb-list li a:hover {
  color: #0056b3;
  text-decoration: underline;
}
.breadcrumb-separator {
  margin: 0 8px;
  color: var(--text-primary);
}
.breadcrumb-list li.active {
  color: #495057;
  font-weight: 500;
}
@media (max-width: 576px) {
  .breadcrumb-list li {
    font-size: 12px;
  }
}
</style>