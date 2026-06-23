@extends('website.master')

@section('content')

<section class="py-5 bg-light">

    <div class="container" style="margin-top:120px;max-width:1100px;">

        <!-- Header -->

        <div class="text-center mb-5">

            <i class="bi bi-shield-check text-success display-3"></i>

            <h1 class="fw-bold display-3 mt-3">
                Refund & Return Policy
            </h1>

            <p class="lead text-muted">
                Clear guidelines for returns, refunds, and exchanges
            </p>

            <div class="d-flex justify-content-center align-items-center gap-3 mt-3">

                <span class="text-muted">
                    <i class="bi bi-clock-fill"></i>
                    Last Updated: 17 June 2026
                </span>

                <span class="badge bg-primary px-3 py-2">
                    Easy Returns
                </span>

            </div>

        </div>

        <!-- Main Card -->

        <div class="card border-0 shadow-sm">

            <div class="card-body p-5">

                <!-- Policy Overview -->

                <div class="row align-items-center">

                    <div class="col-lg-8">

                        <h2 class="fw-bold mb-4">
                            Policy Overview
                        </h2>

                        <p class="text-secondary fs-5">

                            At Sai Suppliers, we strive for complete customer
                            satisfaction. Our refund policy is designed to be
                            transparent, fair, and easy to understand,
                            ensuring a hassle-free resolution process for
                            eligible cases.

                        </p>

                    </div>

                    <div class="col-lg-4 text-center">

                        <div class="bg-primary text-white rounded p-4">

                            <h4 class="fw-bold mb-0">
                                100% Refund on eligible items
                            </h4>

                        </div>

                    </div>

                </div>

                <hr class="my-5">

                <!-- Refund Eligibility -->

                <h2 class="fw-bold mb-4">

                    <i class="bi bi-check-circle-fill text-success me-2"></i>

                    Refund Eligibility

                </h2>

                <p class="text-secondary mb-4">

                    Refunds are processed under the following specific
                    circumstances:

                </p>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <div class="card h-100">

                            <div class="card-body">

                                <h3 class="fw-bold">
                                    Damaged Products
                                </h3>

                                <p class="text-secondary">

                                    Items received in damaged or defective
                                    condition as verified by our quality team.

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 mb-3">

                        <div class="card h-100">

                            <div class="card-body">

                                <h3 class="fw-bold">
                                    Incorrect Items
                                </h3>

                                <p class="text-secondary">

                                    Wrong product delivered compared to
                                    original order specification.

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-4 mb-3">

                        <div class="card h-100">

                            <div class="card-body">

                                <h3 class="fw-bold">
                                    Pre-Shipment Cancellation
                                </h3>

                                <p class="text-secondary">

                                    Orders cancelled before dispatch with
                                    full payment refund.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <hr class="my-5">

                <!-- Non Refundable -->

                <h2 class="fw-bold mb-4">

                    <i class="bi bi-x-circle-fill text-danger me-2"></i>

                    Non-Refundable Items & Conditions

                </h2>

                <div class="alert alert-light border">

                    <h4 class="fw-bold">

                        <i class="bi bi-exclamation-circle-fill text-danger me-2"></i>

                        Important Notes

                    </h4>

                    <p class="mb-0">

                        The following items and situations are exempt
                        from refunds:

                    </p>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <div class="card">

                            <div class="card-body">

                                <h5 class="fw-bold">
                                    Custom Orders
                                </h5>

                                <p class="text-secondary mb-0">

                                    Personalized printing, special sizes,
                                    or custom specifications.

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="card">

                            <div class="card-body">

                                <h5 class="fw-bold">
                                    Customer Damage
                                </h5>

                                <p class="text-secondary mb-0">

                                    Items damaged due to improper handling
                                    after delivery.

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="card">

                            <div class="card-body">

                                <h5 class="fw-bold">
                                    Late Reporting
                                </h5>

                                <p class="text-secondary mb-0">

                                    Issues reported after 7 days of receipt.

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6 mb-3">

                        <div class="card">

                            <div class="card-body">

                                <h5 class="fw-bold">
                                    Opened Sealed Products
                                </h5>

                                <p class="text-secondary mb-0">

                                    Hygiene-sealed products that have
                                    been opened.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <hr class="my-5">

                <!-- Timeline -->

                <h2 class="fw-bold mb-5">
                    Refund Process Timeline
                </h2>

                <div class="row align-items-center mb-4">

                    <div class="col-md-9">

                        <h4 class="fw-bold">
                            Request Submission
                        </h4>

                        <p class="text-secondary">
                            Submit refund request via email or portal.
                        </p>

                    </div>

                    <div class="col-md-3 text-end">

                        <span class="badge bg-secondary">
                            Day 1
                        </span>

                    </div>

                </div>

                <div class="row align-items-center mb-4">

                    <div class="col-md-9">

                        <h4 class="fw-bold">
                            Inspection & Verification
                        </h4>

                        <p class="text-secondary">
                            Our team inspects and validates the claim.
                        </p>

                    </div>

                    <div class="col-md-3 text-end">

                        <span class="badge bg-secondary">
                            48 Hours
                        </span>

                    </div>

                </div>

                <div class="row align-items-center mb-4">

                    <div class="col-md-9">

                        <h4 class="fw-bold">
                            Approval Notification
                        </h4>

                        <p class="text-secondary">
                            You receive approval/rejection email.
                        </p>

                    </div>

                    <div class="col-md-3 text-end">

                        <span class="badge bg-secondary">
                            Day 3
                        </span>

                    </div>

                </div>

                <div class="row align-items-center mb-5">

                    <div class="col-md-9">

                        <h4 class="fw-bold">
                            Refund Processing
                        </h4>

                        <p class="text-secondary">
                            Amount processed to original payment method.
                        </p>

                    </div>

                    <div class="col-md-3 text-end">

                        <span class="badge bg-secondary">
                            5-7 Days
                        </span>

                    </div>

                </div>

                <!-- Support Team -->

                <div class="card border">

                    <div class="card-body p-4">

                        <div class="row align-items-center">

                            <div class="col-lg-8">

                                <h2 class="fw-bold mb-4">

                                    <i class="bi bi-headset text-primary"></i>

                                    Refund Support Team

                                </h2>

                                <p class="text-secondary">

                                    Our dedicated support team is available
                                    to assist you with any refund-related
                                    queries or concerns.

                                </p>

                                <div class="row mt-4">

                                    <div class="col-md-6">

                                        <h5 class="fw-bold">
                                            Email Support
                                        </h5>

                                        <p>
                                            kiran.mahamuni@saisuppliers.com
                                        </p>

                                    </div>

                                    <div class="col-md-6">

                                        <h5 class="fw-bold">
                                            Corporate Office
                                        </h5>

                                        <p>

                                            265 Kasba Peth,<br>

                                            Shankar Market Road,<br>

                                            Phaltan, Dist. Satara – 415523

                                        </p>

                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-4">

                                <div class="card shadow-sm text-center">

                                    <div class="card-body">

                                        <h3 class="fw-bold">
                                            Quick Response Time
                                        </h3>

                                        <h1 class="display-2 text-primary fw-bold">

                                            24-48

                                        </h1>

                                        <h1 class="display-4 text-primary fw-bold">

                                            Hours

                                        </h1>

                                        <p class="text-muted">

                                            Initial response to refund requests

                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Footer -->

                <div class="text-center mt-5">

                    <p class="text-muted">

                        This policy is subject to change without prior notice.
                        Please refer to this page for the latest updates.

                    </p>

                    <p class="text-secondary">

                        © 2026 Sai Suppliers. All rights reserved.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection