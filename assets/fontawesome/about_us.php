<?php 
include 'navs.php';
include 'connection.php';
?>
</div><br class="w3-hide-small w3-hide-medium"><br class="w3-hide-small w3-hide-medium"><br class="w3-hide-small w3-hide-medium">
<div class="w3-col l9 containers"><br class="w3-hide-large">
    <h3 class="w3-padding w3-left" style="text-decoration: underline;font-family: sapi_windows_cp_get;">Okhiria Destiny</h3><br><br>
</div>

<div class="w3-col l7 w3-white containers">
    <?php 
        $query_0 = mysqli_query($conn,"SELECT * FROM about");
        if(mysqli_num_rows($query_0)<1){
            ?>
            <h4 class="w3-text-red w3-padding">Not set yet</h4>
            <?php
        }
        while($output = mysqli_fetch_array($query_0)){
            $id = $output['id'];
            $titles = $output['titles'];
            $about = $output['abouts'];

            ?>
            <h2 class="w3-padding" style="text-decoration: underline;"><?php echo ucfirst($titles); ?></h2>
            <span class="">
                <p class="w3-padding w3-medium"><?php echo $about;?></p>
            </span><br>
            
            <?php
        }
    ?>
    
    
</div><br>
<div class="w3-col l2 s11 w3-margin-left sidecontainer" style="overflow-y: scroll; overflow-x:hidden;"><br>
        <h5>Quic Link</h5>
        <ul>
        <?php
        $query_2 = mysqli_query($conn,"SELECT * FROM notes ORDER BY dates DESC");
        $number = mysqli_num_rows($query_2);
        if ($number<1) {
            ?>
            <div class="w3-center w3-small w3-text-red"><?php echo "There is no quick availebe...";?></div>
            <?php
        }else{
            while ($x = mysqli_fetch_array($query_2)) {
                $quick_id = $x['id'];
                $quick_tit = $x['titles'];
                ?>
                <a href="more.php?id=<?php echo $quick_id; ?>">
                    <li><?php echo $quick_tit; ?></li>
                </a>
                <?php 
            }
        }
        ?>
        </ul>
</div>
</body>
</html>