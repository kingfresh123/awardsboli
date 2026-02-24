<?php
$conn = new mysqli("localhost", "root", "", "music_awards");
$nominees = $conn->query("SELECT * FROM nominees");
?>

<!DOCTYPE html>
<html>
<head>
<title>Ghana Music Awards</title>
<script src="https://js.paystack.co/v1/inline.js"></script>
<style>
body{
    font-family: Arial;
    background:#111;
    color:white;
    margin:0;
}
header{
    background:gold;
    color:black;
    padding:20px;
    text-align:center;
    font-size:24px;
}
.container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
}
.card{
    background:#222;
    width:300px;
    margin:15px;
    padding:15px;
    border-radius:10px;
    text-align:center;
}
.card img{
    width:100%;
    height:250px;
    object-fit:cover;
    border-radius:10px;
}
button{
    background:gold;
    border:none;
    padding:10px;
    width:100%;
    cursor:pointer;
    font-weight:bold;
}
input{
    width:100%;
    padding:8px;
    margin-top:5px;
}
.admin{
    background:#000;
    padding:20px;
    margin-top:50px;
}
</style>
</head>

<body>

<header>GHANA MUSIC AWARDS 2026</header>

<div class="container">

<?php while($row = $nominees->fetch_assoc()) { ?>
<div class="card">
<img src="<?php echo $row['image']; ?>">
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['category']; ?></p>

<input type="email" id="email<?php echo $row['id']; ?>" placeholder="Your Email">
<input type="number" id="votes<?php echo $row['id']; ?>" placeholder="Number of Votes">

<button onclick="payWithPaystack(<?php echo $row['id']; ?>)">
Vote (1 GHS per Vote)
</button>

</div>
<?php } ?>

</div>

<script>
function payWithPaystack(nomineeId){
    let email = document.getElementById("email"+nomineeId).value;
    let votes = document.getElementById("votes"+nomineeId).value;
    let amount = votes * 100; // 1 GHS = 100 pesewas

    var handler = PaystackPop.setup({
        key: 'YOUR_PUBLIC_KEY',
        email: email,
        amount: amount,
        currency: "GHS",
        callback: function(response){
            window.location = "verify.php?reference=" + response.reference + "&nominee=" + nomineeId + "&votes=" + votes + "&email=" + email;
        },
        onClose: function(){
            alert('Payment cancelled');
        }
    });
    handler.openIframe();
}
</script>

</body>
</html>