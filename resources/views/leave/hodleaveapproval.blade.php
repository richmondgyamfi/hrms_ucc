@extends('layouts.app')

@section('title', 'HOD Leave Approval')

@section('content')
    @include('partials.leave-approval-list', [
        'title' => 'HOD Leave Approval',
        'subtitle' => 'Applications awaiting Head of Department approval (first stage).',
        'actionRouteName' => 'leave.hod.action',
    ])
@endsection
