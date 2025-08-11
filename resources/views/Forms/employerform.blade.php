    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Employer Form</title>
    <link rel="stylesheet" href="{{asset('css/EmployerForm.css')}}"/>
    </head>
    <body>
    <div class="container">
    <div class="form-header">
        <h2>EMPLOYER FORM</h2>
        <p>Please fill in your employer details carefully. All fields marked with <span class="red-dot">*</span> are required.</p>
    </div>

    <div class="top-nav">
                <!-- Navigation links for the form steps -->
                <button class="step-btn " onclick="window.location.href='{{ route('customer-profile-form') }}'">
                    1. Customer Profile
                </button>
                <button class="step-btn active" onclick="window.location.href='{{ route('employer-form') }}'">
                    2. Employer Info
                </button>
                <button class="step-btn" onclick="window.location.href='{{ route('spouse-form') }}'">
                    3. Spouse Info
                </button>
                <button class="step-btn" onclick="window.location.href='{{ route('income-deduction-form') }}'">
                4. Income/Deduction
            </button>
        </div>

    <div class="form-section">
        <form action="formsender_2" method="POST">
            @csrf
        <table class="EmployerInfo">
            <tr>
            <td><label for="new_ic">NEW IC :</label><input type="text" id="new_ic" name="new_ic" required /></td>
            <td><label for="employer_old_ic">OLD IC :</label><input type="text" id="employer_old_ic" name="employer_old_ic" required /></td>
            <td><label for="employer_ctos">CTOS :</label><input type="text" id="employer_ctos" name="employer_ctos" required /></td>
            </tr>

            <tr>
            <td><label for="employer_name1">NAME :</label><input type="text" id="employer_name1" name="employer_name1" required /></td>
            <td><label for="salary_num">SALARY NUMBER :</label><input type="text    " id="salary_num" name="salary_num" required /></td>
            <td><label for="employer_name">EMPLOYER NAME :</label><input type="text" id="employer_name" name="employer_name" required /></td>
            </tr>

            <tr>
            <td colspan="3">
                <label for="employer_address_line1">EMPLOYER ADDRESS :</label><br />
                <input type="text" id="employer_address_line1" name="employer_address_line1" required /><br />
                <input type="text" name="employer_address_line2" placeholder="Address Line 2" /><br />
                <input type="text" name="employer_address_line3" placeholder="Address Line 3" />
            </td>
            </tr>

            <tr>
            <td><label for="employer_postcode">POSTCODE :</label><input type="text" id="employer_postcode" name="employer_postcode" required /></td>
            <td>
                <label for="employer_state">STATE :</label>
                <select id="employer_state" name="employer_state" required>
                <option value="">-- Select State --</option>
                <option value="johor">Johor</option>
                <option value="kedah">Kedah</option>
                <option value="kelantan">Kelantan</option>
                <option value="melaka">Melaka</option>
                <option value="negeri_sembilan">Negeri Sembilan</option>
                <option value="pahang">Pahang</option>
                <option value="penang">Pulau Pinang</option>
                <option value="perak">Perak</option>
                <option value="perlis">Perlis</option>
                <option value="sabah">Sabah</option>
                <option value="sarawak">Sarawak</option>
                <option value="selangor">Selangor</option>
                <option value="terengganu">Terengganu</option>
                <option value="kuala_lumpur">Kuala Lumpur</option>
                <option value="putrajaya">Putrajaya</option>
                <option value="labuan">Labuan</option>
                </select>
            </td>
            <td><label for="Employer_tel">TEL NO :</label><input type="tel" id="Employer_tel" name="Employer_tel" /></td>
            </tr>

            <tr>
            <td><label for="designation">DESIGNATION :</label><input type="text" id="designation" name="designation" /></td>
            <td><label for="department">DEPARTMENT :</label><input type="text" id="department" name="department" required /></td>
            <td><label for="ag_branch">AG BRANCH :</label><input type="text" id="ag_branch" name="ag_branch" required /></td>
            </tr>

            <tr>
            <td>
                <label for="job_status">JOB STATUS :</label>
                <select name="job_status" id="job_status" required>
                <option value="">-- Select Job Status --</option>
                <option value="permanent">Permanent</option>
                <option value="contract">Contract</option>
                <option value="temporary">Temporary</option>
                <option value="internship">Internship</option>
                </select>
            </td>
            <td colspan="2">
                <label>CONTRACT :</label><br />
                <input type="number" id="employer_years" name="employer_years" placeholder="Year" min="0" required />
                <label for="employer_years">YEAR</label>
                <input type="number" id="employer_months" name="employer_months" placeholder="Month" min="0" max="11" required />
                <label for="employer_months">MONTH</label>
            </td>
            </tr>

            <tr>
            <td>
                <label for="start_month">START WORK (MNTH/YR) :</label><br />
                <input type="number" id="start_month" name="start_month" placeholder="MM" min="1" max="12" required /> /
                <input type="number" id="start_year" name="start_year" placeholder="YYYY" min="1900" max="2100" required />
            </td>
            <td>
                <label for="retired_age">RETIRED AGE :</label>
                <input type="number" id="retired_age" name="retired_age" placeholder="Age" min="0" required />
                <label for="retired_age">YEARS</label>
            </td>
            </tr>
        </table>

        <div class="form-footer">
            <button type="button" class="nav-btn prev-btn">← PREV</button>
            <button type="submit" class="nav-btn save-next-btn">💾 SAVE & NEXT →</button>
            <button type="submit" class="nav-btn finish-btn">✅ FINISH</button>
        </div>
</div>
        </form>
    </div>
    </div>
    </body>
    </html>
    </body>
    </html>
