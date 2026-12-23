@extends('admin.layout.layout')
@section('content')
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">{{$title}}</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{route('admin_dashboard')}}">Dashboard</a></li>
                                <!-- <li class="breadcrumb-item">{{$title}}</li> -->
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->
            @if(session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session()->get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{$errors->first()}}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="post" id="form-data" action="{{$saveurl}}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" value="{{ old('title',isset($getdata->title) ? $getdata->title : '' )}}" class="form-control" placeholder="Enter title">
                                </div>

                                <div class="mb-3">
                                    <div class="row">
                                    
                                    
                                    @if(empty($getdata))
                                    <div class="col-md-6 ">
                                        <label class="form-label">Gender <span class="text-danger">*</span></label>
                                        <select class="form-select select2" multiple="multiple" name="gender[]">
                                            <option value="">Select Gender</option>
                                            
                                            <option value="1">Male</option>
                                            <option value="2">Female</option>
                                            <option value="3">Other</option>
                                           
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category <span class="text-danger">*</span></label>
                                        <select name="category[]" multiple="multiple" class="form-control select2">
                                            <option value="">Select Category</option>
                                            @foreach($category as $cat)
                                                <option value="{{ $cat->id }}" {{ old('event_category', $getdata->event_category ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Event <span class="text-danger">*</span></label>
                                        <select name="event[]" class="form-control select2" multiple="multiple">
                                            <option value="">Select Event</option>
                                            @foreach($event as $eve)
                                                <option value="{{ $eve->id }}" {{ old('event', $getdata->event ?? '') == $eve->id ? 'selected' : '' }}>{{ $eve->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif

                                    <!--<div class="col-md-6 mb-3">-->
                                    <!--    <label class="form-label">Event Category <span class="text-danger">*</span></label>-->
                                    <!--    <select name="event_category" class="form-control" id="districtSelect">-->
                                    <!--        <option value="">Select Event Category</option>-->
                                    <!--        @foreach($event_cat as $eve_cat)-->
                                    <!--            <option value="{{ $eve_cat->id }}" {{ old('event_category', $getdata->event_category ?? '') == $eve_cat->id ? 'selected' : '' }}>{{ $eve_cat->title }}</option>-->
                                    <!--        @endforeach-->
                                    <!--    </select>-->
                                    <!--</div>-->

                                    <!--<div class="col-md-6 mb-3">-->
                                    <!--    <label class="form-label">Weight Category <span class="text-danger">*</span></label>-->
                                    <!--    <select name="weight_category" class="form-control" id="districtSelect">-->
                                    <!--        <option value="">Select Weight Category</option>-->
                                    <!--        @foreach($weight_category as $waight_cat)-->
                                    <!--            <option value="{{ $waight_cat->id }}" {{ old('weight_category', $getdata->weight_category ?? '') == $waight_cat->id ? 'selected' : '' }}>{{ $waight_cat->title }}</option>-->
                                    <!--        @endforeach-->
                                    <!--    </select>-->
                                    <!--</div>-->

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                        <input type="date" name="start_date" value="{{ old('start_date',isset($getdata->start_date) ? $getdata->start_date : '' )}}" class="form-control" placeholder="Enter Start Date">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">End Date <span class="text-danger">*</span></label>
                                        <input type="date" name="end_date" value="{{ old('end_date',isset($getdata->end_date) ? $getdata->end_date : '' )}}" class="form-control" placeholder="Enter End Date">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check mt-4">
                                            <input type="hidden" name="next_year" value="0">
                                            <input class="form-check-input" type="checkbox" name="next_year" id="next_year" value="1" {{ old('next_year', $getdata->next_year ?? 0) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="next_year">Next Year (age + 1 year)</label>
                                        </div>
                                    </div>
</div>
                                </div>

                                <div>
                                    <button type="submit" class="btn btn-primary w-md">Submit</button>
                                </div>
                            </form>
                        </div>
                        <!-- end card body -->
                    </div>
                    <!-- end card -->
                </div>
            </div>
            <!-- end row -->
        </div>
        <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.0/jquery.min.js"> </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"> </script>
    <script src="https://cdn.ckeditor.com/4.20.1/full/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('editor1');
    </script>
    <script>
        $("#form-data").validate({
            onfocusout: function(element) {
                $(element).valid();
            },
            highlight: function(element, errorClass) {

            },

            rules: {
                'title': {
                    required: true
                },
                'event': {
                    required: true
                },

            },
            messages: {
                'title': "Please Enter title.",
                'event': "Please Select Event.",
            },

            errorPlacement: function(error, element) {
                if (element.attr("name") == "data[Payment][phone]") {
                    error.insertAfter(".error-placement");
                } else {
                    error.insertAfter(element);
                }
            },

            submitHandler: function(form) {

                if (this.valid()) {
                    $('.confirm-reservation-cart').attr("disabled", "disabled");

                    form.submit();
                }
            },
        });
    </script>
    @endsection