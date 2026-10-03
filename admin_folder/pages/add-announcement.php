<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Set Announcement | ImmuCare</title>

    <link rel="stylesheet" href="../style.css">

    <style>

        .form-container {
            max-width: 700px;

            margin: 30px auto;

            background: white;

            padding: 30px;

            border-radius: 18px;

            box-shadow:
                0 4px 15px
                rgba(0,0,0,0.05);
        }

        .form-container h1 {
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
        .form-group textarea,
        .form-group select {
            width: 100%;

            padding: 12px;

            border:
                1px solid #dcebea;

            border-radius: 9px;

            outline: none;
        }

        .form-group textarea {
            resize: vertical;
        }

        .submit-btn {
            background: #58af98;

            color: white;

            border: none;

            padding: 13px 25px;

            border-radius: 10px;

            cursor: pointer;

            font-weight: bold;
        }

        .cancel-btn {
            margin-left: 10px;

            text-decoration: none;

            color: #677f82;
        }

    </style>

</head>

<body>

<div class="form-container">

    <h1>
        Set Announcement
    </h1>

    <form>

        <div class="form-group">

            <label>
                Title
            </label>

            <input
                type="text"
                placeholder="Announcement title"
            >

        </div>


        <div class="form-group">

            <label>
                Message
            </label>

            <textarea
                rows="6"
                placeholder="Write announcement message..."
            ></textarea>

        </div>


        <div class="form-group">

            <label>
                Date
            </label>

            <input
                type="date"
            >

        </div>


        <div class="form-group">

            <label>
                Status
            </label>

            <select>

                <option value="">
                    Select Status
                </option>

                <option>
                    Draft
                </option>

                <option>
                    Published
                </option>

                <option>
                    Archived
                </option>

            </select>

        </div>


        <button
            type="button"
            class="submit-btn"
            onclick="
                alert(
                    'Announcement saving will be added later.'
                )
            "
        >
            Save Announcement
        </button>


        <a
            href="announcements.php"
            class="cancel-btn"
        >
            Cancel
        </a>

    </form>

</div>

</body>

</html>