function login() {
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    if (username == "Pasien" && password == "123456") {
        alert("Selamat anda berhasil login.")
        window.location = "../php/index.php"
        return false;
    } else if (username == "" || password == "") {
        alert("Username dan Password tidak boleh kosong!!!")
        return false;
    }
    else {
        alert('Username & password yang di input salah')
    }
    
}