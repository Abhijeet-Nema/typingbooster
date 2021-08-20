<?php
echo "
<style>
#Footer {
    color : white;
    text-align: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: fixed;
    bottom : 0;
    left: 0;
    width : 100%;
}
</style>
";
echo '
<div class="p-2 bg-dark" id="Footer">
&#169; Copyright ' . date("Y") .' | <em> Typing Booster </em>
</div>
';

?>