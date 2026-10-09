<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Add Staff | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        body {
            background: #edf4f2;
        }

        .form-container {
            max-width: 650px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #315f68;
            font-weight: bold;
        }

        .form-container h1 {
            color: #315f68;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #416f72;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #dcebea;
            border-radius: 9px;
        }

        .button-area {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .save-btn {
            border: none;
            background: #58af98;
            color: white;
            padding: 12px 22px;
            border-radius: 9px;
            font-weight: bold;
            cursor: pointer;
        }

        .cancel-btn {
            text-decoration: none;
            background: #edf2f1;
            color: #677f82;
            padding: 12px 22px;
            border-radius: 9px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="form-container">

    <a
        href="staff.php"
        class="back-btn"
    >
        ← Back to Staff
    </a>

    <h1>
        Add Staff Account
    </h1>

    <form
        action="../backend/add_staff.php"
        method="POST"
    >

        <div class="form-group">

            <label>
                Full Name
            </label>

            <input
                type="text"
                name="full_name"
                placeholder="Example: Santos, Maria"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Username
            </label>

            <input
                type="text"
                name="username"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Password
            </label>

            <input
                type="password"
                name="password"
                minlength="6"
                required
            >

        </div>


        <div class="form-group">

            <label>
                Role
            </label>

            <select
                name="role"
                required
            >

                <option value="">
                    Select Role
                </option>

                <option value="Administrator">
                    Administrator
                </option>

                <option value="Receptionist">
                    Receptionist
                </option>

            </select>

        </div>


        <div class="button-area">

            <button
                type="submit"
                class="save-btn"
            >
                Add Staff
            </button>

            <a
                href="staff.php"
                class="cancel-btn"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

</body>

</html>