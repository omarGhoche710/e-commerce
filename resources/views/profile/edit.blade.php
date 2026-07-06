@extends('Frontend.master')

@section('title', 'Edit Profile')

@section('css')
    <link rel="stylesheet" href="{{ asset('styles/profile.css') }}">
    <style>
        .error-message {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: none;
        }

        .form-group.error input {
            border-color: #dc3545 !important;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 2px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #28a745;
            display: none;
        }

        .error-box {
            background-color: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 2px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #dc3545;
            display: none;
        }

        .password-section-header {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid var(--color-warm-gray);
        }

        .password-section-header h3 {
            margin-bottom: 1rem;
            color: var(--color-soft-black);
            font-size: 1.1rem;
            font-weight: 600;
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
@endsection

@section('content')
    <main>
        <div class="profile-header">
            <h1>Edit Your Profile</h1>
            <p>Update your personal information and preferences</p>
        </div>

        <div class="profile-container">
            <div class="profile-banner">
                <div class="profile-avatar"><img src="{{ asset('images/userLogo.png') }}" alt=""></div>
            </div>

            <div class="form-wrapper">

                {{-- Success Message --}}
                <div class="success-message" id="successMessage"></div>

                {{-- Error Box --}}
                <div class="error-box" id="errorBox">
                    <strong>⚠ Please fix the following errors:</strong>
                    <ul id="errorList"></ul>
                </div>

                <div id="profileForm">

                    <div class="form-grid">
                        {{-- Name Field --}}
                        <div class="form-group" id="nameGroup">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" value="{{ auth()->user()->name }}">
                            <span class="error-message" id="nameError"></span>
                        </div>

                        {{-- Email Field --}}
                        <div class="form-group" id="emailGroup">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ auth()->user()->email }}">
                            <span class="error-message" id="emailError"></span>
                        </div>

                        {{-- Password Section Header --}}
                        <div class="form-group full-width password-section-header">
                            <h3>Change Password (Optional)</h3>
                        </div>

                        {{-- Current Password --}}
                        <div class="form-group" id="currentPasswordGroup">
                            <label for="currentPassword">Current Password</label>
                            <input type="password" id="currentPassword" name="currentPassword"
                                placeholder="Required if changing password">
                            <span class="error-message" id="currentPasswordError"></span>
                        </div>

                        {{-- Empty Space --}}
                        <div class="form-group"></div>

                        {{-- New Password --}}
                        <div class="form-group" id="newPasswordGroup">
                            <label for="newPassword">New Password</label>
                            <input type="password" id="newPassword" name="newPassword"
                                placeholder="8+ chars, uppercase, lowercase, number">
                            <span class="error-message" id="newPasswordError"></span>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="form-group" id="confirmPasswordGroup">
                            <label for="confirmPassword">Confirm New Password</label>
                            <input type="password" id="confirmPassword" name="confirmPassword"
                                placeholder="Re-enter new password">
                            <span class="error-message" id="confirmPasswordError"></span>
                        </div>
                    </div>

                    <div class="button-group">
                        <a href="{{ url('/') }}" class="btn-secondary">Cancel</a>
                        <button type="button" class="btn-primary" id="submitBtn">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const profileForm = document.getElementById('profileForm');
            const submitBtn = document.getElementById('submitBtn');
            const successMessage = document.getElementById('successMessage');
            const errorBox = document.getElementById('errorBox');
            const errorList = document.getElementById('errorList');

            // Clear all errors
            function clearAllErrors() {
                document.querySelectorAll('.form-group').forEach(group => {
                    group.classList.remove('error');
                });
                document.querySelectorAll('.error-message').forEach(error => {
                    error.style.display = 'none';
                    error.textContent = '';
                });
                errorBox.style.display = 'none';
                errorList.innerHTML = '';
                successMessage.style.display = 'none';
            }

            // Show error on specific field
            function showFieldError(fieldName, message) {
                const group = document.getElementById(fieldName + 'Group');
                const errorSpan = document.getElementById(fieldName + 'Error');

                if (group && errorSpan) {
                    group.classList.add('error');
                    errorSpan.textContent = message;
                    errorSpan.style.display = 'block';
                }
            }

            // Show error box with all errors
            function showErrorBox(errors) {
                errorList.innerHTML = '';
                Object.keys(errors).forEach(key => {
                    const li = document.createElement('li');
                    li.textContent = errors[key][0];
                    errorList.appendChild(li);
                });
                errorBox.style.display = 'block';
                errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            // Show success message
            function showSuccess(message) {
                successMessage.textContent = '✓ ' + message;
                successMessage.style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });

                // Auto hide after 5 seconds
                setTimeout(() => {
                    successMessage.style.opacity = '0';
                    successMessage.style.transition = 'opacity 0.5s';
                    setTimeout(() => {
                        successMessage.style.display = 'none';
                        successMessage.style.opacity = '1';
                    }, 500);
                }, 5000);
            }

            // Handle button click
            submitBtn.addEventListener('click', async function () {
                clearAllErrors();

                // Collect form data
                const formData = new FormData();
                formData.append('name', document.getElementById('name').value);
                formData.append('email', document.getElementById('email').value);
                formData.append('currentPassword', document.getElementById('currentPassword').value);
                formData.append('newPassword', document.getElementById('newPassword').value);
                formData.append('confirmPassword', document.getElementById('confirmPassword').value);

                // Show loading state
                submitBtn.disabled = true;
                submitBtn.textContent = 'Saving...';
                profileForm.classList.add('loading');

                try {
                    const response = await fetch('{{ route("profile.update") }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (response.ok) {
                        // Success
                        showSuccess(data.message || 'Profile updated successfully!');

                        // Clear password fields
                        document.getElementById('currentPassword').value = '';
                        document.getElementById('newPassword').value = '';
                        document.getElementById('confirmPassword').value = '';

                    } else if (response.status === 422) {
                        // Validation errors
                        if (data.errors) {
                            // Show errors on fields
                            Object.keys(data.errors).forEach(fieldName => {
                                showFieldError(fieldName, data.errors[fieldName][0]);
                            });

                            // Show error box
                            showErrorBox(data.errors);
                        }
                    } else {
                        // Other errors
                        alert(data.message || 'An error occurred. Please try again.');
                    }

                } catch (error) {
                    console.error('Error:', error);
                    alert('Network error. Please check your connection and try again.');
                } finally {
                    // Reset button state
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Save Changes';
                    profileForm.classList.remove('loading');
                }
            });
        });
    </script>
@endsection
