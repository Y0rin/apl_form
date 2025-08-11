<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Income/Deduction Form</title>
    <link rel="stylesheet" href="{{ asset('css/income_deduction.css') }}">
</head>
<body>

    <form class="form-container" action="{{ url('income-deduction-form') }}" method="POST">
        @csrf
        <h2>INCOME/DEDUCTION FORM</h2>
            <div class="top-nav">
            <!-- Navigation links for the form steps -->
            <button class="step-btn " onclick="window.location.href='{{ route('customer-profile-form') }}'">
                1. Customer Profile
            </button>
            <button class="step-btn" onclick="window.location.href='{{ route('employer-form') }}'">
                2. Employer Info
            </button>
            <button class="step-btn" onclick="window.location.href='{{ route('spouse-form') }}'">
                3. Spouse Info
            </button>
            <button class="step-btn active" onclick="window.location.href='{{ route('income-deduction-form') }}'">
            4. Income/Deduction
        </button>
    </div>
        <p><small>NOTE: PLEASE FILL IN THE FORM. <span class="required">* IS REQUIRED</span>.</small></p>


        <div class="top-info">
            <label>NEW I.C:</label><input type="text" name="new_ic">
            <label>OLD I.C:</label><input type="text" name="old_ic">
            <label>CTOS:</label><input type="text" name="ctos">
        </div>
        <div class="name-info">
            <label>NAME:</label><input type="text" name="name">
        </div>

        <div class="salary-month">
          <label for="salary-month">SALARY MONTH :</label>
            <input type="month" name="salary_month"  placeholder=" MNTH YYYY" required>
          <label> MNTH//YEAR</label>
        </div>

        <div class="income-deduction-table">
            <table>
                <thead>
                    <tr>
                        <th>INCOME</th>
                        <th></th>
                        <th>DEDUCTION</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>BASIC SALARY<span class="required">*</span></td>
                        <td><input name="basic_salary" value="10500.00"></td>
                        <td>EPF</td>
                        <td><input name="epf" value="803.00"></td>
                    </tr>
                    <tr>
                        <td>EKA</td><td><input name="eka" value="0.00"></td>
                        <td>SOCSO</td><td><input name="socso" value="0.00"></td>
                    </tr>
                    <tr>
                        <td>ITP</td><td><input name="itp" value="0.00"></td>
                        <td>INCOME TAX</td><td><input name="income_tax" value="399.40"></td>
                    </tr>
                    <tr>
                        <td>COLA</td><td><input name="cola" value="0.00"></td>
                        <td>ZAKAT</td><td><input name="zakat" value="98.00"></td>
                    </tr>
                    <tr>
                        <td>OTHERS</td><td><input name="income_others" value="0.00"></td>
                        <td>BPA</td><td><input name="bpa" value="0.00"></td>
                    </tr>
                    <tr>
                        <td></td><td></td>
                        <td>IN-TRANSIT</td><td><input name="in_transit" value="0.00"></td>
                    </tr>
                    <tr>
                        <td></td><td></td>
                        <td>OTHERS</td><td><input name="deduction_others" value="0.00"></td>
                    </tr>
                    <tr>
                        <td><strong>TOTAL</strong></td>
                        <td><input name="income_total" value="10500.00"></td>
                        <td><strong>TOTAL</strong></td>
                        <td><input name="deduction_total" value="1300.40"></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button type="button" class="add-btn">+ ADD</button>

        <h3>CASH/PERSONAL LOAN</h3>

        <table class="loan-table">
            <thead>
                <tr>
                    <th>BANK</th>
                    <th>REMARK</th>
                    <th>AMOUNT</th>
                    <th>INSTALLMENT</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="4" class="no-data">NO DATA AVAILABLE IN TABLE</td></tr>
            </tbody>
        </table>

        <div class="loan-info">
            <label>ELIGIBILITY <span class="required">*</span>:
                <input type="number" name="eligibility_percent" value="60"> % = RM
                <input type="text" name="eligibility_amount" value="4999.60">
            </label>

            <label for="bank">BANK <span class="required">*</span></label>
            <input type="text" id="bank" name="bank" list="bankList" required>

            <datalist id="bankList">
                <option value="RHB RHB ISLAMIC BANK BERHAD">
                <option value="MAYBANK BERHAD">
                <option value="BANK ISLAM MALAYSIA">
                <option value="CIMB BANK BERHAD">
                <option value="PUBLIC BANK BERHAD">
                <option value="BANK MUAMALAT MALAYSIA BERHAD">
            </datalist>

            <label>BRANCH: <input type="text" name="branch"></label>
            <label>ACCOUNT NO.: <input name="account_no" value="11439460013459"></label>

            <label>PREFERRED PRODUCT <span class="required">*</span>:
                <select name="preferred_product">
                    <option>I DESTINASI SDN BHD</option>
                </select>
            </label>

            <label>REQUESTED LOAN AMOUNT: <input type="text" name="requested_loan_amount"></label>

            <label>PREFERRED TENURE (YEAR) <span class="required">*</span>:
                <select name="preferred_tenure"><option>...</option></select>
            </label>
        </div>

        <div class="btn-row">
            <button type="button">← PREVIOUS</button>
            <button type="submit">💾 SAVE</button>
            <button type="submit">✅ FINISH</button>
        </div>
    </form>
</body>
</html>
