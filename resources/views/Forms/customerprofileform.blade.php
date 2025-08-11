<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Profile Form</title>
    <link rel="stylesheet" href="{{asset('css/CustomerProfileForm.css') }}">

</head>
<body>
    <div class="container">
        <div class="form-header">
            <h2>CUSTOMER PROFILE FORM</h2>
            <p>Please fill in your details carefully. All fields marked with <span class="red-dot">*</span> are required.</p>
        </div>
        <div class="top-nav">
            <div class="steps-nav">

            <!-- Navigation links for the form steps -->
            <button class="step-btn active" onclick="window.location.href='{{ route('customer-profile-form') }}'">
                1. Customer Profile
            </button>
            <button class="step-btn" onclick="window.location.href='{{ route('employer-form') }}'">
                2. Employer Info
            </button>
            <button class="step-btn" onclick="window.location.href='{{ route('spouse-form') }}'">
                3. Spouse Info
            </button>
            <button class="step-btn" onclick="window.location.href='{{ route('income-deduction-form') }}'">
            4. Income/Deduction
        </button>

            </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <form action="formsender_1" method="post">
                @csrf

                 <h2 class="CustomerProfileForm" > Customer Profile</h2>
                <table class="CustomerProfile">

                    <tr>
                        <td >
                            <label> NEW IC:</label>
                            <input type="text" name="new_ic" pattern="\d{12}" maxlength="12" required placeholder="E.g. 990101145123">

                        </td>

                        <td>
                            <label> OLD IC:</label>
                                <input type="text" name="old_ic" maxlength="10">
                        </td>
                        <td>
                            <label> CTOS:</label>
                            <input type="text" name="ctos">
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label> Full NAME:</label>
                            <input type="text" name="full_name">
                        </td>
                    </tr>
                    <tr><td><label>DATE OF BIRTH:</label>
                        <input type="date" name="DoB">
                    </td></tr>
                    <tr>
                        <td>
                            <label for="race">Race:</label>
                            <select name="race" id="race">
                                    <option value="">---</option>
                                    <option value="malay">Malay</option>
                                    <option value="chinese">Chinese</option>
                                    <option value="indian">Indian</option>
                                    <option value="bumiputera_sabah">Bumiputera Sabah</option>
                                    <option value="bumiputera_sarawak">Bumiputera Sarawak</option>
                                    <option value="orang_asli">Orang Asli (Peninsular)</option>
                                    <option value="others">Others</option>
                                    <option value="Foreigners"> Foreigners</option>
                                </select></td>

                            <td>
                                <label for="gender">Gender:</label>
                                <select name="gender" id="gender">
                                        <option value="">---</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                 </select>
                             </td>
                    </tr>
                    <tr>
                        <td>
                            <label>TEL(R):</label>
                            <input type="number" name="rtel">
                        </td>
                        <td>
                            <label>TEL(HP):</label>
                            <input type="number" name="hptel">
                        </td>
                    </tr>
                     <tr>
                        <td>
                        <label>Adress(R):</label>
                        <input type="text" name="AdressLine1">
                        <input type="text" name="AdressLine2">
                        <input type="text" name="AdressLine3">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label>POST CODE:</label>
                            <input type="text" name="postcode">
                        </td>
                        <td>
                            <label>STATE:</label>
                        <select name="state" required>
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
                            <option value="kuala_lumpur">Wilayah Persekutuan Kuala Lumpur</option>
                            <option value="putrajaya">Wilayah Persekutuan Putrajaya</option>
                            <option value="labuan">Wilayah Persekutuan Labuan</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Maritial-Status">Maritial:Status</label>
                            <select name="Maritial-Status" id="Maritial-Status">
                            <option value="0">- - - -</option>
                            <option value="1">Single</option>
                            <option value="2">Married</option>
                            <option value="3">Divorced</option>
                            <option value="4"> Widowed</option>
                            <option value="5">Seperated</option>
                            </select>
                        </td>

                      <td>
                        <label for="Obligation"> Obligation</label>
                        <input type="text" name="Obligation">
                      </td>
                    </tr>

                     <tr>
                        <td>
                        <label>Adress(KG):</label>
                        <input type="text" name="KGAdressLine1">
                        <input type="text" name="KGAdressLine2">
                        <input type="text" name="KGAdressLine3">
                        </td>
                    </tr>

                    <tr>
                        <td>
                        <label>POST CODE:</label>
                        <input type="text" name="kg_postcode">
                        </td>





                        <td>
                        <label>STATE:</label>
                        <select name="state" required>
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
                            <option value="kuala_lumpur">Wilayah Persekutuan Kuala Lumpur</option>
                            <option value="putrajaya">Wilayah Persekutuan Putrajaya</option>
                            <option value="labuan">Wilayah Persekutuan Labuan</option>
                            </select>

                        </td>
                    </tr>

                    <tr>
                        <td>
                            <Label> CHILD 0-18:</Label>
                            <input type="number" name="child_u18"  min="0" value="0">
                        </td>
                        <td>
                            <label> CHILD > 18:</label>
                            <input type="number" name=" child_18plus"  min="0" value="0">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="resident">RESIDENT</label>
                            <select name="resident" id="resident" required> RESIDENT
                                <option value="0"></option>
                                <option value="1"> Yes</option>
                                <option value="2"> No</option>
                            </select>
                        </td>
                        <td>
                            <label for="Bumiputera">Bumiputera</label>
                            <select name="Bumiputera" id="Bumiputera" required>
                                <option value="0"></option>
                                <option value="1">Yes</option>
                                <option value="2">No</option>
                            </select>

                        </td>
                    </tr>
                </table>
                <h2 class="CustomerAgent">CUSTOMER AGENT</h2>
                <div class="agent-section">
                    <label class="section-title">AGENT</label><br>
                    <input type="text" class="short-input">
                    <input type="text" class="long-input">
                    <button type="button" class="agent-button">🔑 AGENT</button>
                </div>
                <div class="form-footer" style="margin-top:20px; display:flex; justify-content:flex-end; gap:10px;">
                    <button type="button" class="nav-btn prev-btn" style="background-color:#f0f0f0; color:#3e86c4; border:none; border-radius:4px; padding:8px 15px; font-weight:bold;">← PREV</button>
                    <button type="submit" class="nav-btn save-next-btn" style="background-color:#3cb371; color:white; border:none; border-radius:4px; padding:8px 15px; font-weight:bold;">💾 SAVE & NEXT →</button>
                    <button type="submit" class="nav-btn finish-btn" style="background-color:#007bff; color:white; border:none; border-radius:4px; padding:8px 15px; font-weight:bold;">✅ FINISH</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
