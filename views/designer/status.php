<?php 
$pageCss = ['designer', 'style'];
ob_start(); 
?>

<div class="designer-status-page">
    <div class="status-container">
        <!-- Header -->
        <div class="status-header">
            <h1>Check Application Status</h1>
            <p>Enter your email to check your designer registration status</p>
        </div>

        <!-- Status Card -->
        <div class="status-card">
            <div class="status-search-form">
                <div class="status-form-group">
                    <label>Email Address</label>
                    <input type="email" id="emailInput" class="status-form-input" placeholder="Enter your registered email" required>
                </div>
                
                <button type="button" class="btn-check-status" id="checkStatusBtn">Check Status</button>
            </div>

            <div id="statusResult" class="status-result-container"></div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require BASE_PATH . '/views/layouts/app.php';
?>


<script>
$(document).ready(function() {
    $('#checkStatusBtn').click(function() {
        const email = $('#emailInput').val().trim();
        
        if (!email) {
            alert('Please enter your email address');
            return;
        }
        
        if (!isValidEmail(email)) {
            alert('Please enter a valid email address');
            return;
        }
        
        $(this).prop('disabled', true).text('Checking...');
        
        $.ajax({
            url: BASE_URL + '/designer/check-status',
            method: 'POST',
            data: { email: email },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showStatus(response.status, response.message, response.rejection_reason, response.registered_on);
                } else {
                    alert(response.message || 'No registration found');
                }
            },
            error: function(xhr, status, error) {
                console.error('Status Check Error:', error);
                alert('Error checking status. Please try again.');
            },
            complete: function() {
                $('#checkStatusBtn').prop('disabled', false).text('Check Status');
            }
        });
    });
    
    // Allow Enter key to submit
    $('#emailInput').keypress(function(e) {
        if (e.which === 13) {
            $('#checkStatusBtn').click();
        }
    });
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function showStatus(status, message, rejectionReason, registeredOn) {
        let html = '';
        let statusClass = 'status-' + status;
        let icon = '';
        
        if (status === 'pending') {
            icon = '⏳';
        } else if (status === 'approved') {
            icon = '✅';
        } else if (status === 'rejected') {
            icon = '❌';
        }
        
        html = `
            <div class="status-icon">${icon}</div>
            <h3 class="status-title">${status.charAt(0).toUpperCase() + status.slice(1)}</h3>
            <p class="status-message">${message}</p>
        `;
        
        if (registeredOn) {
            html += `<p class="status-message" style="margin-top: 10px; font-size: 0.9rem;"><strong>Registered on:</strong> ${registeredOn}</p>`;
        }
        
        if (status === 'rejected' && rejectionReason) {
            html += `
                <div class="rejection-reason">
                    <strong>Reason:</strong> ${rejectionReason}
                </div>
            `;
        }
        
        if (status === 'approved') {
            html += `
                <div class="status-login-link">
                    <a href="${BASE_URL}/designer/login">Login to Your Account →</a>
                </div>
            `;
        }
        
        $('#statusResult').removeClass('status-pending status-approved status-rejected')
                          .addClass(statusClass)
                          .html(html)
                          .fadeIn();
    }
});
</script>