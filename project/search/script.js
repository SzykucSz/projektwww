function show_results(str) {  
    const a = document.getElementById("results");  
    if (str.length == 0) {
        a.innerHTML = "";
        return;
    } else {
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                a.innerHTML = this.responseText;
            }
        }
        xmlhttp.open("GET", "quickresults.php?q="+str, true);
        xmlhttp.send();
    }
}