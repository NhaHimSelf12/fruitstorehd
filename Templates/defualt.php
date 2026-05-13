<body class="contents">
<div class="fruit">
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Angkor&family=Koulen&display=swap');
   </style>
    <script type="text/javascript" src="Js/angular.js"></script>
    <?php include("Components/Tops.php");?>
</div>
<div class="l_content">
    <?php include("Page/".(isset($_GET["P"])?$_GET["P"]:"GetStart").".php");?>
</div>
</body>