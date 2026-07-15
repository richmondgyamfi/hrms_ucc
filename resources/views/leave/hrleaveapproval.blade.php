@extends('layouts.app')

@section('title', 'HR Leave Approval')

@section('content')
    @include('partials.leave-approval-list', [
        'title' => 'HR Leave Approval',
        'subtitle' => 'Applications approved by HOD and awaiting final HR approval.',
        'actionRouteName' => 'leave.hr.action',
    ])
@endsection
