@extends('layouts.dashboard')
@section('title','Banner')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Banner Settings</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Banner</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <form method="POST" action="{{ route('admin.banner.update') }}" enctype="multipart/form-data">
            @csrf

            <h5 class="mb-3">Slider Images</h5>
            @for($i=1;$i<=2;$i++)
            <div class="mb-4">
                <label class="form-label">Slider Image {{$i}} (1366x800)</label>
                <input type="file" name="slider_image{{$i}}" class="form-control">
                @if(isset($banner->{"slider_image$i"}))
                    <img src="{{ asset($banner->{"slider_image$i"}) }}" style="height:100px;margin-top:5px;">
                @endif
                <input type="text" name="slider_text{{$i}}_h4" placeholder="H4 Text" class="form-control mt-1" value="{{ $banner->{"slider_text{$i}_h4"} ?? '' }}">
                <input type="text" name="slider_text{{$i}}_h3" placeholder="H3 Text" class="form-control mt-1" value="{{ $banner->{"slider_text{$i}_h3"} ?? '' }}">
            </div>
            @endfor

            <h5 class="mb-3">Short Banners (PNG, 400 height)</h5>
            @for($i=1;$i<=2;$i++)
            <div class="mb-4">
                <label class="form-label">Short Banner {{$i}} Image</label>
                <input type="file" name="short_banner{{$i}}_image" class="form-control">
                @if(isset($banner->{"short_banner{$i}_image"}))
                    <img src="{{ asset($banner->{"short_banner{$i}_image"}) }}" style="height:100px;margin-top:5px;">
                @endif
                <input type="text" name="short_banner{{$i}}_h5" placeholder="H5 Text" class="form-control mt-1" value="{{ $banner->{"short_banner{$i}_h5"} ?? '' }}">
                <input type="text" name="short_banner{{$i}}_h1" placeholder="H1 Text" class="form-control mt-1" value="{{ $banner->{"short_banner{$i}_h1"} ?? '' }}">
            </div>
            @endfor
            <h5 class="mb-3">Ad Banners</h5>
@for($i=1;$i<=3;$i++)
    <div class="mb-4">
        <label class="form-label">Ad Banner {{$i}} Image</label>
        <input type="file" name="ad_banner{{$i}}" class="form-control">
        @if(isset($banner->{"ad_banner{$i}"}))
            <img src="{{ asset($banner->{"ad_banner{$i}"}) }}" style="height:100px;margin-top:5px;">
        @endif
        <input type="text" name="ad{{$i}}_url" placeholder="Redirect URL" class="form-control mt-1" 
               value="{{ $banner->{"ad{$i}_url"} ?? '' }}">
    </div>
@endfor



            <div class="text-end">
                <button class="btn btn-success">Save</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
.card {
    border-radius: 0.75rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.card-body {
    padding: 1rem;
}

.form-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

input.form-control {
    border-radius: 0.5rem;
    padding: 0.5rem 1rem;
    margin-bottom: 0.5rem;
}

button.btn {
    border-radius: 0.5rem;
    padding: 0.5rem 1.5rem;
}
h5 {
    font-weight: 600;
    margin-top: 1rem;
}
</style>

@endsection
