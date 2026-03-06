window.onload = function () {

    let request = new XMLHttpRequest();

    request.open("GET", "nav.html", true);

    request.onload = function () {

        if (request.status === 200) {

            document.getElementById("navbar").innerHTML = request.responseText;

            
            let paginaActual = window.location.pathname.split("/").pop();

            let links = document.querySelectorAll("#navbar a");

            links.forEach(function(link){

                let href = link.getAttribute("href");

                if(href === paginaActual){
                    link.classList.add("active");
                }

            });

        }

    };

    request.send();

};