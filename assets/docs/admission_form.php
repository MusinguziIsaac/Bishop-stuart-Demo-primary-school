<?php
/**
 * Printable / Downloadable Admission Form
 * Bishop Stuart Demonstration Primary School
 * Accessible at /assets/docs/admission_form.php
 * Forces browser download as a print-ready HTML page
 */
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admission Application Form – Bishop Stuart Demonstration Primary School</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            color: #000;
            background: #fff;
            padding: 20mm 18mm;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #003366;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .header img { width: 80px; margin-bottom: 8px; }
        .header h1 { font-size: 16pt; color: #003366; text-transform: uppercase; letter-spacing: 1px; }
        .header h2 { font-size: 12pt; color: #c8960c; margin: 4px 0; }
        .header p  { font-size: 9pt; color: #555; }

        .form-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            color: #003366;
            text-transform: uppercase;
            border: 2px solid #003366;
            padding: 8px;
            margin: 18px 0;
            letter-spacing: 1px;
        }

        .section-heading {
            background: #003366;
            color: #fff;
            font-size: 10pt;
            font-weight: bold;
            padding: 5px 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin: 18px 0 10px;
        }

        .field-row {
            display: flex;
            gap: 20px;
            margin-bottom: 14px;
        }
        .field {
            flex: 1;
        }
        .field label {
            display: block;
            font-size: 9pt;
            color: #333;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .field .line {
            border-bottom: 1px solid #333;
            min-height: 22px;
            width: 100%;
        }
        .field.full { flex: 2; }

        .passport-box {
            width: 100px;
            height: 120px;
            border: 1.5px solid #333;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 8pt;
            color: #777;
            flex-shrink: 0;
        }

        .top-row {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }
        .top-fields { flex: 1; }

        .declaration {
            border: 1px solid #003366;
            padding: 10px 14px;
            margin-top: 20px;
            font-size: 9pt;
            line-height: 1.6;
            background: #f9f9f9;
        }

        .signature-row {
            display: flex;
            gap: 40px;
            margin-top: 24px;
        }
        .sig-block { flex: 1; }
        .sig-block .sig-line {
            border-bottom: 1px solid #333;
            margin-bottom: 4px;
            min-height: 40px;
        }
        .sig-block label { font-size: 9pt; font-weight: bold; color: #333; }

        .office-use {
            border: 2px solid #003366;
            padding: 12px 16px;
            margin-top: 24px;
        }
        .office-use h4 {
            font-size: 10pt;
            color: #003366;
            text-transform: uppercase;
            margin-bottom: 10px;
            border-bottom: 1px solid #003366;
            padding-bottom: 4px;
        }

        .checkbox-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 9pt;
        }
        .checkbox-item .box {
            width: 14px;
            height: 14px;
            border: 1px solid #333;
            display: inline-block;
            flex-shrink: 0;
        }

        .photo-note { font-size: 8pt; color: #555; text-align: center; margin-top: 4px; }

        .footer-note {
            text-align: center;
            font-size: 8pt;
            color: #555;
            margin-top: 28px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }

        @media print {
            body { padding: 10mm 12mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<!-- Print Button -->
<div class="no-print" style="text-align:center;margin-bottom:20px;">
    <button onclick="window.print()" style="background:#003366;color:#fff;border:none;padding:10px 28px;font-size:13pt;border-radius:6px;cursor:pointer;margin-right:10px;">
        🖨️ Print / Save as PDF
    </button>
    <a href="/admissions.php" style="background:#c8960c;color:#fff;text-decoration:none;padding:10px 24px;font-size:13pt;border-radius:6px;">
        📝 Apply Online
    </a>
</div>

<!-- School Header -->
<div class="header">
    <img src="/assets/images/logo.png" alt="School Logo" onerror="this.style.display='none'">
    <h1>Bishop Stuart Demonstration Primary School</h1>
    <h2>Admission Application Form – Academic Year 2026/2027</h2>
    <p>Bishop Stuart Hill, Mbarara, Uganda &bull; Tel: +256 485 420555 &bull; Email: admissions@bishopstuart.ac.ug</p>
</div>

<div class="form-title">Student Admission Application Form</div>

<!-- Photo + Class Applied -->
<div class="top-row">
    <div class="top-fields">
        <div class="field-row">
            <div class="field">
                <label>Class Applying For <span style="color:red">*</span></label>
                <div class="line"></div>
            </div>
            <div class="field">
                <label>Academic Year</label>
                <div class="line" style="line-height:22px;padding-left:4px;">2026 / 2027</div>
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label>Date of Application</label>
                <div class="line"></div>
            </div>
            <div class="field">
                <label>Application Reference No.</label>
                <div class="line"></div>
            </div>
        </div>
    </div>
    <div>
        <div class="passport-box">Passport<br>Size<br>Photo</div>
        <p class="photo-note">Affix recent<br>passport photo</p>
    </div>
</div>

<!-- Section 1: Student Details -->
<div class="section-heading">Section 1: Student Information</div>

<div class="field-row">
    <div class="field">
        <label>First Name <span style="color:red">*</span></label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Last Name <span style="color:red">*</span></label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Other Names</label>
        <div class="line"></div>
    </div>
</div>

<div class="field-row">
    <div class="field">
        <label>Date of Birth <span style="color:red">*</span></label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Gender <span style="color:red">*</span></label>
        <div style="display:flex;gap:16px;margin-top:6px;">
            <div class="checkbox-item"><span class="box"></span> Male</div>
            <div class="checkbox-item"><span class="box"></span> Female</div>
        </div>
    </div>
    <div class="field">
        <label>Nationality</label>
        <div class="line"></div>
    </div>
</div>

<div class="field-row">
    <div class="field">
        <label>Religion</label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Medical Conditions / Allergies</label>
        <div class="line"></div>
    </div>
</div>

<!-- Section 2: Parent/Guardian -->
<div class="section-heading">Section 2: Parent / Guardian Information</div>

<div class="field-row">
    <div class="field full">
        <label>Full Name of Parent/Guardian <span style="color:red">*</span></label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Relationship <span style="color:red">*</span></label>
        <div class="line"></div>
    </div>
</div>

<div class="field-row">
    <div class="field">
        <label>Phone Number <span style="color:red">*</span></label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Alternative Phone Number</label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Email Address <span style="color:red">*</span></label>
        <div class="line"></div>
    </div>
</div>

<div class="field-row">
    <div class="field full">
        <label>Home / Residential Address</label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Occupation</label>
        <div class="line"></div>
    </div>
</div>

<!-- Section 3: Previous School -->
<div class="section-heading">Section 3: Previous School (if applicable)</div>

<div class="field-row">
    <div class="field full">
        <label>Name of Previous School</label>
        <div class="line"></div>
    </div>
    <div class="field">
        <label>Last Class Attended</label>
        <div class="line"></div>
    </div>
</div>

<div class="field">
    <label>Reason for Transferring / Applying</label>
    <div class="line" style="margin-bottom:8px;"></div>
    <div class="line"></div>
</div>

<!-- Section 4: Documents -->
<div class="section-heading">Section 4: Documents to Submit</div>

<div class="checkbox-row" style="margin-top:6px;">
    <div class="checkbox-item"><span class="box"></span> Copy of Birth Certificate</div>
    <div class="checkbox-item"><span class="box"></span> Previous Report Card / Results</div>
    <div class="checkbox-item"><span class="box"></span> 2 Passport-size Photos</div>
    <div class="checkbox-item"><span class="box"></span> Immunization Card</div>
    <div class="checkbox-item"><span class="box"></span> Transfer Letter (if applicable)</div>
</div>

<!-- Declaration -->
<div class="declaration">
    <strong>Declaration by Parent/Guardian:</strong><br>
    I hereby certify that the information provided in this form is true, complete and correct to the best of my knowledge.
    I agree to abide by the rules and regulations of Bishop Stuart Demonstration Primary School.
    I understand that any false information may result in the cancellation of my child's admission.
</div>

<!-- Signatures -->
<div class="signature-row">
    <div class="sig-block">
        <div class="sig-line"></div>
        <label>Signature of Parent/Guardian</label>
    </div>
    <div class="sig-block">
        <div class="sig-line"></div>
        <label>Date</label>
    </div>
    <div class="sig-block">
        <div class="sig-line"></div>
        <label>Signature of Student (if applicable)</label>
    </div>
</div>

<!-- Office Use Only -->
<div class="office-use">
    <h4>For Office Use Only</h4>
    <div class="field-row">
        <div class="field">
            <label>Received By:</label>
            <div class="line"></div>
        </div>
        <div class="field">
            <label>Date Received:</label>
            <div class="line"></div>
        </div>
        <div class="field">
            <label>Reference No.:</label>
            <div class="line"></div>
        </div>
    </div>
    <div class="field-row" style="margin-top:8px;">
        <div class="field">
            <label>Application Status:</label>
            <div style="display:flex;gap:16px;margin-top:6px;">
                <div class="checkbox-item"><span class="box"></span> Approved</div>
                <div class="checkbox-item"><span class="box"></span> Rejected</div>
                <div class="checkbox-item"><span class="box"></span> Waitlisted</div>
                <div class="checkbox-item"><span class="box"></span> Pending</div>
            </div>
        </div>
        <div class="field">
            <label>Approved By (Head Teacher):</label>
            <div class="line"></div>
        </div>
    </div>
</div>

<div class="footer-note">
    Bishop Stuart Demonstration Primary School &bull; Bishop Stuart Hill, Mbarara, Uganda &bull; Tel: +256 485 420555<br>
    This form must be submitted along with all required documents. Incomplete forms will not be processed.
</div>

</body>
</html>
