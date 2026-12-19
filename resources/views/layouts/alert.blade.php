@if(session()->has('message'))
<div class="alert alert-{{ Session::get('color') }} d-flex align-items-center" role="alert">
    <div class="flex-00-auto">
        <i class="fa fa-fw fa-check"></i>
    </div>
    <div class="flex-fill ml-3">
        <p class="mb-0">{{ session('message') }}</p>
    </div>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif