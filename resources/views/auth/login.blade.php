@extends('layouts.app')

@section('content')
<div style="height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--bg-alt);">
    <div class="glass animate-fade-in" style="width: 100%; max-width: 450px; padding: 3rem; border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.05);">
        <div style="text-align: center; margin-bottom: 2.5rem;">
            <h1 style="font-size: 2rem; margin-bottom: 0.5rem; color: #1e293b;">Welcome Back</h1>
            <p style="color: var(--text-muted);">Please enter your details to login</p>
        </div>

        <form id="loginForm">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Email Address</label>
                <input type="email" id="email" required placeholder="admin@dokan.com" 
                       style="width: 100%; padding: 1rem; border-radius: 12px; border: 1px solid #e2e8f0; background: white; outline: none; transition: border-color 0.3s;">
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem;">Password</label>
                <input type="password" id="password" required placeholder="••••••••" 
                       style="width: 100%; padding: 1rem; border-radius: 12px; border: 1px solid #e2e8f0; background: white; outline: none; transition: border-color 0.3s;">
            </div>

            <div id="error-msg" style="color: var(--secondary); margin-bottom: 1rem; font-size: 0.9rem; display: none; text-align: center;"></div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1.25rem; font-size: 1rem;">Sign In</button>
        </form>

        <p style="text-align: center; margin-top: 2rem; color: var(--text-muted); font-size: 0.9rem;">
            Secured by Dokan Identity
        </p>
    </div>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const errorMsg = document.getElementById('error-msg');
        
        errorMsg.style.display = 'none';

        try {
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email, password })
            });

            const data = await response.json();

            if (response.ok) {
                // Store token and user data
                localStorage.setItem('auth_token', data.access_token);
                localStorage.setItem('user', JSON.stringify(data.user));

                // Redirect based on role
                if (data.user.role === 'admin') {
                    window.location.href = '/admin/dashboard';
                } else {
                    window.location.href = '/';
                }
            } else {
                errorMsg.innerText = data.message || 'Login failed. Please try again.';
                errorMsg.style.display = 'block';
            }
        } catch (error) {
            errorMsg.innerText = 'Something went wrong. Connection error.';
            errorMsg.style.display = 'block';
        }
    });
</script>
@endsection
