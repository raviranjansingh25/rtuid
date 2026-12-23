@extends('subadmin.layout.layout')
@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">{{ $title }}</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('subadmin_dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('subadmin_tournament') }}">Tournament</a></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="post" id="form-data" action="{{ $saveurl }}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" value="{{ old('title', $getdata->title ?? '') }}" class="form-control" placeholder="Enter title">
                                </div>

                                <div class="alert alert-info">
                                    District: <strong>{{ $assignedDistrictName }}</strong> (locked)
                                </div>

                                @if(empty($getdata))
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Gender <span class="text-danger">*</span></label>
                                        <select class="form-select select2" multiple name="gender[]">
                                            <option value="1">Male</option>
                                            <option value="2">Female</option>
                                            <option value="3">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Category <span class="text-danger">*</span></label>
                                        <select name="category[]" multiple class="form-control select2">
                                            @foreach($category as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Event <span class="text-danger">*</span></label>
                                        <select name="event[]" class="form-control select2" multiple>
                                            @foreach($event as $eve)
                                            <option value="{{ $eve->id }}">{{ $eve->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                                        <input type="date" name="start_date" value="{{ old('start_date', $getdata->start_date ?? '') }}" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">End Date <span class="text-danger">*</span></label>
                                        <input type="date" name="end_date" value="{{ old('end_date', $getdata->end_date ?? '') }}" class="form-control">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check mt-4">
                                            <input type="hidden" name="next_year" value="0">
                                            <input class="form-check-input" type="checkbox" name="next_year" id="next_year" value="1" {{ old('next_year', $getdata->next_year ?? 0) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="next_year">Next Year (age + 1 year)</label>
                                        </div>
                                    </div>
                                </div>

                                <label class="form-label mt-2">District Tournament Options</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input type="hidden" name="district_apply_open" value="0">
                                            <input class="form-check-input" type="checkbox" name="district_apply_open" id="district_apply_open" value="1" {{ old('district_apply_open', $getdata->district_apply_open ?? 0) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="district_apply_open">District Apply Tournament ON</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input type="hidden" name="district_draw_sheet_open" value="0">
                                            <input class="form-check-input" type="checkbox" name="district_draw_sheet_open" id="district_draw_sheet_open" value="1" {{ old('district_draw_sheet_open', $getdata->district_draw_sheet_open ?? 0) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="district_draw_sheet_open">District Draw Sheet ON</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input type="hidden" name="coach_apply_weight_open" value="0">
                                            <input class="form-check-input" type="checkbox" name="coach_apply_weight_open" id="coach_apply_weight_open" value="1" {{ old('coach_apply_weight_open', $getdata->coach_apply_weight_open ?? 0) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="coach_apply_weight_open">Coach Apply Tournament Weight ON</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check mb-2">
                                            <input type="hidden" name="athlete_apply_weight_open" value="0">
                                            <input class="form-check-input" type="checkbox" name="athlete_apply_weight_open" id="athlete_apply_weight_open" value="1" {{ old('athlete_apply_weight_open', $getdata->athlete_apply_weight_open ?? 0) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="athlete_apply_weight_open">Athlete Login Apply Tournament ON</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary w-md">{{ $button ?? 'Submit' }}</button>
                                    <a href="{{ route('subadmin_tournament') }}" class="btn btn-secondary">Back</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
