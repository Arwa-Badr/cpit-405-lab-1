/*
 * Student ID:   2106071
 * Student Name: Arwa Badr
 * CPIT405 - Lab 11 Assessment
 */

document.getElementById("loadBtn").addEventListener("click", loadData);

function loadData() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "students.php", true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                const data = JSON.parse(xhr.responseText);
                console.log(data);
                data.forEach(function (s) {
                    console.log(s.Name + ": " + s.Total);
                });
            } else {
                console.error("Request failed: " + xhr.status);
            }
        }
    };

    xhr.send();
}
