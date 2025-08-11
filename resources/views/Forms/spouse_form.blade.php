<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>idsb form- spouse-form</title>
    <link rel="stylesheet" href="{{asset('css/spouseform.css')}}">
</head>
<body>
<div class="container form-container">
    <div class="form-header">
        <h2>SPOUSE FORM</h2>
        <p>Note: Please fill in your employer details carefully. All fields marked with <span class="red-dot">*</span> are required.</p>
    </div>

    <div class="top-nav">
      <div class="steps-nav">
            <!-- Navigation links for the form steps -->
            <button class="step-btn " onclick="window.location.href='{{ route('customer-profile-form') }}'">
                1. Customer Profile
            </button>
            <button class="step-btn" onclick="window.location.href='{{ route('employer-form') }}'">
                2. Employer Info
            </button>
            <button class="step-btn active" onclick="window.location.href='{{ route('spouse-form') }}'">
                3. Spouse Info
            </button>
            <button class="step-btn " onclick="window.location.href='{{ route('income-deduction-form') }}'">
            4. Income/Deduction
        </button>
      </div>
    </div>

    <div class="spouse-form">
        <form action="formsender_4" method="post">
            @csrf
            <table class="Spouse">
                <tr>
                    <td>
                        <label for="spouse_new_ic">NEW IC :</label>
                        <input type="text" id="spouse_new_ic" name="spouse_new_ic" required />
                    </td>
                    <td>
                        <label for="spouse_old_ic">OLD IC :</label>
                        <input type="text" id="spouse_old_ic" name="spouse_old_ic" required />
                    </td>

                    <td>
                        <label for="spouse_ctos">CTOS :</label>
                        <input type="text" id="spouse_ctos" name="spouse_ctos" required />
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="spouse_name1">NAME :</label>
                        <input type="text" id="spouse_name1" name="spouse_name1" required />
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="spouse_old_ic2"> OLD IC :</label>
                        <input type="text" id="spouse_old_ic2" name="spouse_old_ic2" required />
                    </td>
                    <td>
                        <label for="new_ic2">NEW IC</label>
                        <input type="text" id="new_ic2" name="new_ic2" required />
                    </td>
                    <td>
                        <label for="Spouse-Gender">GENDER</label>
                        <select id="Spouse-Gender" name="Spouse-Gender" required>
                            <option value="">--SELECT--</option>
                            <option value="1"> MALE</option>
                            <option value="2">FEMALE</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>
                    <label for="employer_name2">EMPLOYER NAME :</label>
                    <input type="text" id="employer_name2" name="employer_name2" required />
                    </td>
                </tr>
                <tr>
                    <td colspan="3">
                        <label for="spouse_address_line1">SPOUSE ADDRESS :</label><br />
                        <input type="text" id="spouse_address_line1" name="spouse_address_line1" required /><br />
                        <input type="text" name="spouse_address_line2"  /><br />
                        <input type="text" name="spouse_address_line3"  />
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="spouse_postcode">POSTCODE :</label>
                        <input type="text" id="spouse_postcode" name="spouse_postcode" required />
                    </td>

                    <td>
                        <label for="spouse_state">STATE :</label>
                        <select id="spouse_state" name="spouse_state" required>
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
                </tr>
                    <tr>
                        <td>
                            <label for="spouse_tel">TEL (O) :</label>
                            <input type="tel" id="spouse_tel" name="spouse_tel" />
                        </td>
                        <td>
                            <label for="spouse_mobile">TEL (HP) :</label>
                            <input type="tel" id="spouse_mobile" name="spouse_mobile" />
                    </tr>
                <tr>
                    <td>
                        <label for="Spouse-DoB"> Date of Birth<label>
                        <input type="date" id="Spouse-DoB" name="Spouse-DoB" required />
                    </td>

                    <td>
                        <label for="Date_start_work">Start Work :</label>
                        <input type="date" id="Date_start_work" name="Date_start_work" required />
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="designation"> DESIGNATION</label>
                        <input type="text" id="designation" name="designation" />
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="department"> DEPARTMENT :</label>
                        <input type="text" id="department" name="department" required />
                    </td>
                </tr>
                <tr>
                    <td>
                        <label for="S-Bumiputera"> BUMIPUTERA :</label>
                        <select id="S-Bumiputera" name="S-Bumiputera" required>
                            <option value="">--SELECT--</option>
                            <option value="1">YES</option>
                            <option value="2">NO</option>
                    </td>

                    <td>
                        <label for="Spouse-race"> RACE :</label>
                        <select id="Spouse-race" name="Spouse-race" required>
                            <option value="">--SELECT--</option>
                            <option value="malay">Malay</option>
                            <option value="chinese">Chinese</option>
                            <option value="indian">Indian</option>
                            <option value="iban">Iban</option>
                            <option value="kadazan_dusun">Kadazan-Dusun</option>
                            <option value="bidayuh">Bidayuh</option>
                            <option value="orang_asli">Orang Asli</option>
                            <option value="sikh">Sikh</option>
                            <option value="others">Others</option>
                            </select>
                        </td>
                    </td>
                    <td>
                        <label for="spouse-salary"> SALARY (RM)</label>
                        <input type="number" id="spouse_salary" name="spouse_salary"  step="0.01" required />
                    </td>
                </tr>
            </table>
        </form>

      </div>

      <div class="form-footer">
      <button type="button" class="nav-btn prev-btn">← PREV</button>
      <button type="submit" class="nav-btn save-next-btn">💾 SAVE & NEXT →</button>
      <button type="submit" class="nav-btn finish-btn">✅ FINISH</button>
    </div>
    </div>

</body>
</html>
