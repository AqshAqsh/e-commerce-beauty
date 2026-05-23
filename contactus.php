<?php
session_start();
include "db.php";
include "header.php";
include "links.php";

?>

<style>
.contact-box{
  max-width:500px;
  margin:80px auto;
  background:#fff;
  padding:25px;
  border-radius:12px;
  box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.btn-custom{
  background:#f54284;
  color:#fff;
  width:100%;
  border:none;
  padding:10px;
  border-radius:25px;
}

.btn-custom:hover{
  background:#f70a61;
}
</style>

<div class="contact-box">

  <h3 class="text-center mb-3">Contact Us</h3>


<?php if(isset($_GET['sent'])) { ?>
<script>
  alert("Message sent successfully!");
</script>
<?php } ?>

  <form action="contact_insert.php" method="POST">

    <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>

    <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>

    <textarea name="message" class="form-control mb-3" rows="4" placeholder="Message" required></textarea>

    <button class="btn-custom" type="submit">Send</button>

  </form>

</div>

<?php include "footer.php"; ?>