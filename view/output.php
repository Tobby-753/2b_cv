<?php
if (isset($_POST['submit'])) {
    $folder = "../assets/uploads/";
    $filename = $_FILES['profile']['name'];
    $tmp_file = $_FILES['profile']['tmp_name'];

    $path = $folder . $filename;
    move_uploaded_file($tmp_file, $path);
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> Welcome <?= $_POST['name'] ?></title>
        <link rel="stylesheet" href="../assets/css/cv.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    </head>

    <body>
        <div class="cv">
            <div class="mainhead">
                <div class="header">
                    <div class="imgtem">
                        <div class="imagebox">
                            <img src="<?= $path ?>" alt="">
                        </div>
                    </div>
                    <div class="headtext">
                        <h1><b><?= $_POST['name'] ?></b></h1>
                        <p id="tagline">"<?= $_POST['tagline'] ?>"</p><br>
                        <div class="hd">
                            <p><?= $_POST['age'] ?></p>
                            <p>
                                <?= ($_POST['gender'] === 'male') ? '♂️' : '♀️' ?>
                            </p>
                            <p><?= $_POST['zodiac'] ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="main">
                <div class="aside">
                    <h3><i class="fas fa-graduation-cap"></i> Education</h3>
                    <p><?= $_POST['edu'], ' Batch ', $_POST['batch'] ?></p>
                    <h3>Program</h3>
                    <p><?= $_POST['course'] ?></p>
                    <h3>Contacts</h3>

                    <p><i class="fas fa-phone"></i> <?= htmlspecialchars($_POST['phone']) ?></p>

                    <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($_POST['email']) ?></p>

                    <p><i class="fab fa-facebook"></i> <?= htmlspecialchars($_POST['fblink']) ?></p>

                    <p><i class="fab fa-instagram"></i> <?= htmlspecialchars($_POST['iglink']) ?></p>

                    <p><i class="fab fa-linkedin"></i> <?= htmlspecialchars($_POST['inlink']) ?></p>
                </div>

                <div class="center">
                    <div class="sum">
                        <h3>Summary</h3>
                        <p><?= $_POST['summary'] ?></p>
                    </div>

                    <div class="maincon">
                        <h3>Achievements</h3>
                        <h4><i class="fas fa-trophy"></i> Awards</h4>
                        <ul>
                            <?php
                            if (!empty($_POST['certs'])) {
                                foreach ($_POST['certs'] as $ach) {
                                    if (!empty(trim($ach))) {
                                        echo "<li>" . htmlspecialchars($ach) . "</li>";
                                    }
                                }
                            }
                            ?>
                        </ul>

                        <h4><i class="fas fa-code"></i> Projects</h4>
                        <ul>
                            <?php
                            if (!empty($_POST['projects'])) {
                                foreach ($_POST['projects'] as $pro) {
                                    if (!empty(trim($pro))) {
                                        echo "<li>" . htmlspecialchars($pro) . "</li>";
                                    }
                                }
                            }
                            ?>
                        </ul>

                        <h3>Experience</h3>
                        <ul>
                            <?php
                            if (!empty($_POST['exp'])) {
                                foreach ($_POST['exp'] as $expe) {
                                    if (!empty(trim($expe))) {
                                        echo "<li>" . htmlspecialchars($expe) . "</li>";
                                    }
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>

            <br>

            <footer>
                <div class="foot">
                    <h3>Additional Informations</h3>
                    <div class="extra">
                        <div class="exskill">
                            <h4><i class="fas fa-gears"></i> Skills</h4>
                            <ul>
                                <?php
                                if (!empty($_POST['skill'])) {
                                    foreach ($_POST['skill'] as $sc) {
                                        if (!empty(trim($sc))) {
                                            echo "<li>" . htmlspecialchars($sc) . "</li>";
                                        }
                                    }
                                }
                                ?>
                            </ul>
                        </div>
                        <div class="exhob">
                            <h4><i class="fas fa-palette"></i> Hobbies</h4>
                            <ul>
                                <?php
                                if (!empty($_POST['hobbies'])) {
                                    foreach ($_POST['hobbies'] as $hob) {
                                        if (!empty(trim($hob))) {
                                            echo "<li>" . htmlspecialchars($hob) . "</li>";
                                        }
                                    }
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <h4><i class="fas fa-language"></i> Languages</h4>
                    <ul>
                        <?php
                        if (!empty($_POST['language'])) {
                            foreach ($_POST['language'] as $lang) {
                                if (!empty(trim($lang))) {
                                    echo "<li>" . htmlspecialchars($lang) . "</li>";
                                }
                            }
                        }
                        ?>
                    </ul>
                </div>
            </footer>
        </div>
    </body>

    </html>

<?php
}
?>