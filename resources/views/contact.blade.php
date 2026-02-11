@extends('layout')

@section('title')
    Contact Us
    <!-- <link rel="stylesheet" href="style.css"> -->
@endsection

@section('content')
<div class="contact-wrapper">
    <div class="contact-container">
        <!-- Main Content -->
        <div class="contact-content">
            <!-- Icon -->
            <div class="contact-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <!-- Title -->
            <h1 class="contact-title">Need Help?</h1>

            <!-- Message -->
            <div class="contact-message">
                <p>If you encounter any queries, issues, or glitches while using our platform, we're here to help!</p>
            </div>

            <!-- Instructions Box -->
            <div class="instructions-box">
                <div class="instruction-item">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Capture the Issue</h3>
                        <p>Take a screenshot or record your screen showing the problem</p>
                    </div>
                </div>

                <div class="instruction-item">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Send to Support</h3>
                        <p>Email your screenshot/recording to our support team</p>
                    </div>
                </div>

                <div class="instruction-item">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>We'll Respond</h3>
                        <p>Our team will review and get back to you within 24-48 hours</p>
                    </div>
                </div>
            </div>

            <!-- Email Button -->
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=support@jobportal.com"
                target="_blank"
                class="email-button">
                    
                    <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                    <span>Email Support</span>
                </a>


            <!-- Support Email Display -->
            <div class="support-email">
                <p>Or send directly to: <strong>support@jobportal.com</strong></p>
            </div>

            <!-- Additional Info -->
            <div class="additional-info">
                <div class="info-grid">
                    <div class="info-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div>
                            <h4>Response Time</h4>
                            <p>24-48 hours</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div>
                            <h4>Include Details</h4>
                            <p>URL, error messages</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div>
                            <h4>Screenshot Tips</h4>
                            <p>Full screen capture helps</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tips Section -->
            <div class="tips-section">
                <h3>📸 Quick Screenshot Tips</h3>
                <div class="tips-grid">
                    <div class="tip-card">
                        <strong>Windows:</strong>
                        <p>Press <kbd>Win + Shift + S</kbd></p>
                    </div>
                    <div class="tip-card">
                        <strong>Mac:</strong>
                        <p>Press <kbd>Cmd + Shift + 4</kbd></p>
                    </div>
                    <div class="tip-card">
                        <strong>Screen Record:</strong>
                        <p>Use built-in tools or OBS</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    
</style>
@endsection