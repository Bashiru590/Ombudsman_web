<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lodge Complaint - Office of the Ombudsman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-blue: #003366; --accent-gold: #C5A059; }
        body { background-color: #f4f7f9; font-family: 'Segoe UI', sans-serif; }
        .form-header { 
            background: var(--primary-blue); 
            color: white; 
            padding: 40px 0; 
            border-bottom: 5px solid var(--accent-gold); 
            position: relative;
        }
        .card { border: none; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .section-title { color: var(--primary-blue); border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; font-weight: 700; }
        .btn-primary { background-color: var(--primary-blue); border: none; }
        .btn-primary:hover { background-color: #002244; }
        .btn-warning { background-color: var(--accent-gold); border: none; color: white; }
        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .back-home:hover { color: var(--accent-gold); }
    </style>
</head>
<body>

<header class="form-header mb-5">
    <div class="container">
        <a href="index.php" class="back-home"><i class="fas fa-arrow-left me-2"></i> Back to Home</a>
        
        <div class="text-center">
            <h1 class="fw-bold">Formal Complaint Lodgement</h1>
            <p class="mb-0">Please provide accurate details to help us investigate your case effectively.</p>
        </div>
    </div>
</header>

<div class="container mb-5">
    <form action="process-complaint.php" method="POST" id="complaintForm">
        <div class="row g-4">
            
            <div class="col-lg-12">
                <div class="card p-4 mb-4">
                    <h4 class="section-title"><i class="fas fa-user me-2"></i>Complainant Information</h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name of Complainant</label>
                            <input type="text" name="complainant_name" class="form-control" placeholder="Enter your full name" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="">Select...</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Group">Group</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Postal Address</label>
                            <textarea name="postal_address" class="form-control" rows="1" placeholder="City, District, Province"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-4 h-100">
                    <h4 class="section-title"><i class="fas fa-users-cog me-2"></i>Next of Kin</h4>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Name of Next of Kin</label>
                            <input type="text" name="nok_name" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="nok_phone" class="form-control" placeholder="+232...">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="nok_email" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Postal Address</label>
                            <textarea name="nok_address" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-4 h-100 border-start border-4 border-danger">
                    <h4 class="section-title text-danger"><i class="fas fa-building me-2"></i>Respondent (Accused)</h4>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Name of Respondent / Institution</label>
                            <input type="text" name="respondent_name" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="respondent_phone" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="respondent_email" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Postal Address</label>
                            <textarea name="respondent_address" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card p-4">
                    <h4 class="section-title"><i class="fas fa-file-alt me-2"></i>Complaint Specifics</h4>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Date of Incident</label>
                            <input type="date" name="incident_date" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label d-block">Internal Procedure Exhausted?</label>
                            <div class="mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="internal_proc" value="Yes" id="procYes">
                                    <label class="form-check-label" for="procYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="internal_proc" value="No" id="procNo" checked>
                                    <label class="form-check-label" for="procNo">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Case Summary (Description of Complaint)</label>
                            <textarea name="case_summary" class="form-control" rows="5" placeholder="Provide a detailed description of what happened..." required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Remedy Sought (What do you want to happen?)</label>
                            <textarea name="remedy" class="form-control" rows="3" placeholder="e.g. Reinstatement, Apology, Compensation..." required></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 text-center mt-4 mb-5">
                <button type="button" class="btn btn-secondary btn-lg px-5 me-2" onclick="window.print()"><i class="fas fa-eye me-2"></i> Preview</button>
                <button type="submit" class="btn btn-primary btn-lg px-5">Submit Complaint <i class="fas fa-paper-plane ms-2"></i></button>
            </div>

        </div>
    </form>
</div> 



<footer class="bg-dark text-white py-4">
    <div class="container text-center small">
        <p class="mb-1">&copy; 2026 Office of the Ombudsman Sierra Leone. All Rights Reserved.</p>
        <p class="text-muted mb-0">Confidentiality is guaranteed for all submissions under the Ombudsman Act.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>