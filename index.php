<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/styles.css">
    <title>Create Your Own CV</title>
</head>

<body>
    <form action="./view/output.php" method="POST" enctype="multipart/form-data" class="form">

        <h1>Create Your CV</h1>

        <section>
            <h2>Personal Information</h2>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Profile Picture</label>
                <input type="file" name="profile" required>
            </div>

            <div class="form-group">
                <label>Tagline</label>
                <textarea name="tagline" required></textarea>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Program</label>
                    <input type="text" name="course" required>
                </div>

                <div class="form-group">
                    <label>Age</label>
                    <input type="number" name="age" required>
                </div>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" required>
            </div>

            <div class="form-group">
                <label>Summary</label>
                <textarea name="summary" required></textarea>
            </div>
        </section>

        <section>
            <h2>Contact</h2>

            <div class="form-group">
                <label>Phone</label>
                <input type="tel" name="phone" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Facebook</label>
                <input type="text" name="fblink">
            </div>

            <div class="form-group">
                <label>Instagram</label>
                <input type="text" name="iglink">
            </div>

            <div class="form-group">
                <label>LinkedIn</label>
                <input type="text" name="inlink">
            </div>
        </section>

        <section>
            <h2>Background</h2>

            <div class="form-group">
                <label>School Graduated</label>
                <input type="text" name="edu" required>
            </div>

            <div class="form-group">
                <label>Year Graduated</label>
                <input type="number" name="batch" required>
            </div>

            <label>Projects</label>
            <div id="projects">
                <div class="input-row">
                    <input type="text" name="projects[]">
                    <button type="button" onclick="addField('projects','projects[]', 4)">+</button>
                </div>
            </div>

            <label>Achievements</label>
            <div id="achievements">
                <div class="input-row">
                    <input type="text" name="certs[]">
                    <button type="button" onclick="addField('achievements','certs[]', 4)">+</button>
                </div>
            </div>

            <label>Experience</label>
            <div id="experience">
                <div class="input-row">
                    <textarea name="exp[]"></textarea>
                    <button type="button" onclick="addField('experience','exp[]', 4)">+</button>
                </div>
            </div>
        </section>

        <section>
            <h2>More Information</h2>

            <div class="form-group">
                <label>Zodiac Sign</label>
                <input type="text" name="zodiac">
            </div>

            <label>Skills</label>
            <div id="skills">
                <div class="input-row">
                    <input type="text" name="skill[]">
                    <button type="button" onclick="addField('skills','skill[]', 4)">+</button>
                </div>
            </div>

            <label>Languages</label>
            <div id="languages">
                <div class="input-row">
                    <input type="text" name="language[]">
                    <button type="button" onclick="addField('languages','language[]', 4)">+</button>
                </div>
            </div>

            <label>Hobbies</label>
            <div id="hobbies">
                <div class="input-row">
                    <input type="text" name="hobbies[]">
                    <button type="button" onclick="addField('hobbies','hobbies[]', 4)">+</button>
                </div>
            </div>
        </section>

        <button type="submit" value="submit" name="submit" class="submit-btn">Generate CV</button>

    </form>
    <script src="./assets/js/java.js"></script>
</body>

</html>