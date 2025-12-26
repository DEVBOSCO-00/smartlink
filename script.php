<?php 
    $nom=$_POST["name"];
    $email=$_POST["email"];
    $message=$_POST["message"];
    $monmail="devbosco00@gmail.com";
    $headers="From: .$email";
    if (mail($monmail, $nom, $message, $headers)) {
        echo"   
        <script>
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Votre message a \u00e9t\u00e9 envoy\u00e9 avec succ\u00e8s !');
            this.reset();
        });
        </script>";
    } else {
        echo"   
        <script>
            alert('Votre message n'as pas \u00e9t\u00e9 envoy\u00e9 avec succ\u00e8s bien remplit !');
            this.reset();
        });
        </script>";
    }
?> 