<?php include 'header.php'; ?>


    <style>
        
       
        h1 {
            margin-top:30px;
            text-align: center;
            color: #000;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -8px;
        }
        .form-column {
            flex: 1;
            padding: 0 8px;
            min-width: 180px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }
        input[type="text"], 
        input[type="email"], 
        select, 
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            transition: border 0.3s;
        }
        input[type="text"]:focus, 
        input[type="email"]:focus, 
        select:focus, 
        textarea:focus {
            border-color: #3498db;
            outline: none;
        }
        .measurement-header {
            display: flex;
            background: #0a0a0aff;
            color: white;
            padding: 8px 10px;
            border-radius: 4px 4px 0 0;
            margin-bottom: 8px;
        }
        .measurement-title {
            flex: 1;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
        }
        .measurement-row {
            display: flex;
            margin-bottom: 10px;
        }
        .measurement-label {
            flex: 1;
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        .measurement-inputs {
            display: flex;
            flex: 1;
            gap: 8px;
        }
        .measurement-inputs input {
            text-align: center;
            padding: 8px;
        }
        .compact-group {
            background: #f9f9f9;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #eee;
        }
        .submit-btn {
            background-color: #121213ff;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
           margin-left:490px;
            transition: background-color 0.3s;
            margin-top: 15px;
             margin-bottom: 30px;
        }
        .submit-btn:hover {
            background-color: #3498db;
        }
        @media (max-width: 768px) {
            .form-column {
                flex: 100%;
            }
            .measurement-header {
                flex-direction: column;
            }
            .measurement-row {
                flex-direction: column;
            }
            .measurement-inputs {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Custom Jacket Order Form</h1>
        <form id="jacketForm">
            <div class="form-row">
                <div class="form-column">
                    <div class="form-group">
                        <label for="fullName">Full Name *</label>
                        <input type="text" id="fullName" name="fullName" required>
                    </div>
                </div>
                <div class="form-column">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
            </div>

            <div class="compact-group">
                <div class="measurement-header">
                    <div class="measurement-title">Shoulder</div>
                    <div class="measurement-title">Chest</div>
                    <div class="measurement-title">Waist</div>
                    <div class="measurement-title">Hip</div>
                    <div class="measurement-title">Sleeve</div>
                    <div class="measurement-title">Length</div>
                </div>
                
                <div class="measurement-row">
                    <div class="measurement-label">Inches</div>
                    <div class="measurement-label">Inches</div>
                    <div class="measurement-label">Inches</div>
                    <div class="measurement-label">Inches</div>
                    <div class="measurement-label">Inches</div>
                    <div class="measurement-label">Inches</div>
                </div>
                
                <div class="measurement-row">
                    <div class="measurement-inputs">
                        <input type="text" id="shoulderInches" name="shoulderInches" placeholder="38">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="chestInches" name="chestInches" placeholder="38">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="waistInches" name="waistInches" placeholder="34">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="hipInches" name="hipInches" placeholder="40">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="sleeveInches" name="sleeveInches" placeholder="25">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="jacketInches" name="jacketInches" placeholder="30">
                    </div>
                </div>
                
                <div class="measurement-row">
                    <div class="measurement-label">CM</div>
                    <div class="measurement-label">CM</div>
                    <div class="measurement-label">CM</div>
                    <div class="measurement-label">CM</div>
                    <div class="measurement-label">CM</div>
                    <div class="measurement-label">CM</div>
                </div>
                
                <div class="measurement-row">
                    <div class="measurement-inputs">
                        <input type="text" id="shoulderCm" name="shoulderCm" placeholder="97">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="chestCm" name="chestCm" placeholder="97">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="waistCm" name="waistCm" placeholder="86">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="hipCm" name="hipCm" placeholder="102">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="sleeveCm" name="sleeveCm" placeholder="64">
                    </div>
                    <div class="measurement-inputs">
                        <input type="text" id="jacketCm" name="jacketCm" placeholder="76">
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-column">
                    <div class="form-group">
                        <label for="fabric">Fabric *</label>
                        <select id="fabric" name="fabric" required>
                            <option value="">Select a fabric</option>
                            <option value="sheep-leather">Sheep Leather</option>
                            <option value="cow-leather">Cow Leather</option>
                        </select>
                    </div>
                </div>
                <div class="form-column">
                    <div class="form-group">
                        <label for="color">Color Preference</label>
                        <input type="text" id="color" name="color" placeholder="e.g., Black, Brown, Navy">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="notes">Additional Notes</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Any special requests or instructions..."></textarea>
            </div>

            <button type="submit" class="submit-btn">Submit Order</button>
        </form>
    </div>

    <script>
        document.getElementById('jacketForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your order! We will contact you soon to confirm details.');
        });

        // Auto-convert between inches and cm
        const measurementFields = [
            { inches: 'shoulderInches', cm: 'shoulderCm' },
            { inches: 'chestInches', cm: 'chestCm' },
            { inches: 'waistInches', cm: 'waistCm' },
            { inches: 'hipInches', cm: 'hipCm' },
            { inches: 'sleeveInches', cm: 'sleeveCm' },
            { inches: 'jacketInches', cm: 'jacketCm' }
        ];

        measurementFields.forEach(field => {
            const inchesInput = document.getElementById(field.inches);
            const cmInput = document.getElementById(field.cm);

            inchesInput.addEventListener('input', function() {
                if (this.value && !isNaN(this.value)) {
                    cmInput.value = (this.value * 2.54).toFixed(2);
                } else {
                    cmInput.value = '';
                }
            });

            cmInput.addEventListener('input', function() {
                if (this.value && !isNaN(this.value)) {
                    inchesInput.value = (this.value / 2.54).toFixed(2);
                } else {
                    inchesInput.value = '';
                }
            });
        });
    </script>


<?php include 'footer.php'; ?>
