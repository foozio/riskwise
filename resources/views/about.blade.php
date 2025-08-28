@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">{{ __('About RiskWise IRM') }}</div>

                <div class="card-body">
                    <p>RiskWise IRM is a comprehensive Integrated Risk Management solution built with Laravel and Filament.</p>
                    
                    <h3>Key Features</h3>
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Risk Management Tools</h4>
                            <ul>
                                <li>Risk register for identifying, assessing, and documenting risks</li>
                                <li>Risk scoring matrix (impact vs. likelihood)</li>
                                <li>Risk treatment plans (mitigate, accept, transfer, avoid)</li>
                            </ul>
                            
                            <h4>Governance and Compliance Monitoring</h4>
                            <ul>
                                <li>Framework for mapping risks to regulations and standards</li>
                                <li>Automated compliance checks and alerts</li>
                                <li>Compliance dashboard with status indicators</li>
                            </ul>
                            
                            <h4>ISO Control Management</h4>
                            <ul>
                                <li>Controls based on ISO standards (e.g., ISO 27001)</li>
                                <li>Link controls to specific risks and assets</li>
                                <li>Control testing and effectiveness reporting</li>
                            </ul>
                        </div>
                        
                        <div class="col-md-6">
                            <h4>Business Effectiveness Tools</h4>
                            <ul>
                                <li>Business impact analysis (BIA)</li>
                                <li>Incident and issue tracking</li>
                                <li>Action item management</li>
                            </ul>
                            
                            <h4>Document Management</h4>
                            <ul>
                                <li>Secure storage for risk-related documents</li>
                                <li>Version control and audit trail</li>
                            </ul>
                            
                            <h4>User Management</h4>
                            <ul>
                                <li>Role-based access control (Administrator, Manager, User)</li>
                                <li>Granular permissions system</li>
                            </ul>
                            
                            <h4>SaaS Features</h4>
                            <ul>
                                <li>Tenant management for multiple clients</li>
                                <li>White-labeling options</li>
                                <li>Client-specific configurations</li>
                            </ul>
                        </div>
                    </div>
                    
                    <p>This system provides organizations with a holistic approach to managing risks across all business functions.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection