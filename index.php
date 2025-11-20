<?php
//Information for the meta
 $title = "Barbie Girl"; //song title
 $artist = "Aqua"; // artist
 $theme = "fun and playful"; //theme
//numeric examples
 $verse = 2;
 $repeat = 2;

 $total = $verse + $repeat; // total of the parts
 $juggle = "5" + 3;

 //list examples
 $nouns = ["Barbie", "imagination", "world", "life", "party"];
 $verbs = ["play", "kiss", "touch", "dance", "say"];
 $adjectives = ["fantastic", "plastic", "blonde", "pink", "glamor"];

 //complete lyrics
 $verseIntro = ["Hiya, Barbie", "Hi, Ken", "You wanna go for a ride?", "Sure, Ken", "Jump in"];

 $verse1 = ["I'm a blonde bimbo girl in a fantasy world", 
            "You're my doll, rock and roll, feel the glamor in pink", 
            "Kiss me here, touch me there, hanky-panky"];

 $refrain = ["You can touch, you can play", "If you say I'm always yours, ooh woah"];

 $verse2 = ["Make me walk, make me talk, do whatever you please", 
            "I can act like a star, I can beg on my knees"];

 $bridge = ["Come on, Barbie, let's go party", "Ah, ah, ah, yeah", 
            "Come on, Barbie, let's go party", "Ooh woah, ooh woah", 
            "Come on, Barbie, let's go party", "Ah, ah, ah, yeah", 
            "Come on, Barbie, let's go party", "Ooh woah, ooh woah"];
 
 $post = ["Come on, Barbie, let's go party", "Ah, ah, ah, yeah", 
            "Come on, Barbie, let's go party", "Ooh woah, ooh woah", 
            "Come on, Barbie, let's go party", "Ah, ah, ah, yeah", 
            "Come on, Barbie, let's go party", "Ooh woah, ooh woah"];

 $chorus = ["I'm a Barbie girl in the Barbie world", 
            "Life in plastic, it's fantastic", 
            "You can brush my hair, undress me everywhere", 
            "Imagination, life is your creation"];

 $verseOutro = ["Oh, I'm having so much fun", 
                "Well, Barbie, we're just getting started", 
                "Oh, I love you Ken"];
//for the header
 $full = $title . " by " . $artist; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $title; ?></title>
    <style>
        body{
            font-family: Georgia, serif;
            padding : 20px;
            background-color: lightpink;
            color: black;    
        }

        h1, h2{
            background: rgba(0, 0, 0, 0.05);
            padding: 10px;
            border-radius: 10px;
        }

        .photo {
            width: 260px;
            border-radius: 15px;
            margin: 10px 0;
            box-shadow: 0px 0px 12px gray;
        }

        p{
            background: rgba(0, 0, 0, 0.05);
            padding: 6px;
            border-radius: 8px;
            width: fit-content;
        }

        footer{
            background: rgba(0, 0, 0, 0.05);
            padding: 10px;
            border-radius: 10px;
            text-align: center;

        }
    </style>
</head>
<body>
    <h1><?php echo $full; ?></h1>
    
    <img class ="photo" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQsEccSA8mkzsjouady3HTj4-S_yQwl5PR_7Q&s" alt="Ken">
    <img class ="photo" src="https://media.newyorker.com/photos/64baa7a29e87508ed764fdf3/4:3/w_1616,h_1212,c_limit/Brody-Barbie-Review.jpg" alt="Barbie"> 

    <p><strong>Theme:</strong> <?php echo $theme; ?> </p>
    <p><strong>Total Parts:</strong> <?php echo $total; ?> </p>
    <p><strong>Juggling Result:</strong> <?php echo $juggle; ?> </p>
    
    <h2>Intro</h2>
    <?php foreach ($verseIntro as $line) echo "<p>$line</p>"; ?>

    <h2>Chorus</h2>
    <?php foreach ($chorus as $line) echo "<p>$line</p>"; ?>

    <h2>Post-Chorus</h2>
    <?php foreach ($post as $line) echo "<p>$line</p>"; ?>

    <h2>Verse 1</h2>
    <?php foreach ($verse1 as $line) echo "<p>$line</p>"; ?>

    <h2>Refrain</h2>
    <?php foreach ($refrain as $line) echo "<p>$line</p>"; ?>

    <h2>Verse 2</h2>
    <?php foreach ($verse2 as $line) echo "<p>$line</p>"; ?>

    <h2>Bridge</h2>
    <?php foreach ($bridge as $line) echo "<p>$line</p>"; ?>

    <h2>Outro</h2>
    <?php foreach ($verseOutro as $line) echo "<p>$line</p>"; ?>

    <h2>Nouns</h2>
    <p><?php echo implode(", ", $nouns); ?></p>

    <h2>Verbs</h2>
    <p><?php echo implode(", ", $verbs); ?></p>

    <h2>Adjectives</h2>
    <p><?php echo implode(", ", $adjectives); ?></p>

    <footer>Made by: Yuries Heaven R. Enriquez | CYB-201</footer>
</body>
</html>
