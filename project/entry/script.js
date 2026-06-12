let entry;
function starting(a) {
    entry = a;
}
function delete_entry() {
    if (confirm("Jesteś pewien?")) {
        document.location = ("delete.php?name="+entry);
    }
}
function add_score(n) {
    let a = document.getElementById("score");
    let children = a.children;
    for (let i = 0; i != 10; i++) {
        if (i < n) {
            children[i].style.color = 'black';
        } else {
            children[i].style.color = 'blue';
        }
    }
    let xmlhttp = new XMLHttpRequest();
    xmlhttp.open("GET", "scoreupdate.php?score=" + n +"&game=" + encodeURIComponent(entry), true);
    xmlhttp.send();
}