@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h3>Welcome to RiskWise IRM</h3>
                            <p>RiskWise Integrated Risk Management is a comprehensive platform designed to help organizations identify, assess, and mitigate risks across all business functions.</p>
                            
                            <h4>Key Modules</h4>
                            <ul>
                                <li>Risk Management</li>
                                <li>Compliance Monitoring</li>
                                <li>ISO Control Management</li>
                                <li>Business Impact Analysis</li>
                                <li>Incident Tracking</li>
                                <li>Document Management</li>
                            </ul>
                        </div>
                        
                        <div class="col-md-6">
                            <h4>Getting Started</h4>
                            <p>To begin managing risks in your organization:</p>
                            <ol>
                                <li>Create risks in the Risk Register</li>
                                <li>Map risks to compliance requirements</li>
                                <li>Assign controls to mitigate risks</li>
                                <li>Track incidents and action items</li>
                                <li>Maintain business impact assessments</li>
                            </ol>
                            
                            <div class="mt-4">
                                <a href="/admin" class="btn btn-primary">Access Admin Panel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection