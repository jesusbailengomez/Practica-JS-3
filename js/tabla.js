document.addEventListener("DOMContentLoaded", () => {

    let users = [];
    let usuarioEditando = null;

    const filtro = document.getElementById("filtro");
    const tbody = document.getElementById("usuariosTabla");

    function pintarTabla() {

        const texto = filtro.value.toLowerCase();
        tbody.innerHTML = "";

        let usersAMostrar;

        if (texto.length < 3) {

            usersAMostrar = users;

        } else {

            usersAMostrar = users.filter(user =>
                user.nombre.toLowerCase().includes(texto) ||
                user.apellidos.toLowerCase().includes(texto)
            );

        }

        usersAMostrar.forEach(user => {

            const fila = document.createElement("tr");

            fila.innerHTML = `
                <td>
                    <button class="btn-eliminar" data-id="${user.id}">X</button>
                    <button class="btn-editar" data-id="${user.id}">Editar</button>
                </td>
                <td>${user.nombre}</td>
                <td>${user.apellidos}</td>
                <td>${user.telefono}</td>
                <td>${user.email}</td>
                <td>${user.sexo}</td>
            `;

            tbody.appendChild(fila);

        });

    }

    filtro.addEventListener("input", pintarTabla);


    document.addEventListener("click", e => {

        if (e.target.classList.contains("btn-eliminar")) {

            const id = e.target.dataset.id;

            fetch("ws/deleteUsuario.php", {

                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ id: id })

            })
            .then(res => res.json())
            .then(data => {

                Swal.fire("Correcto", "Usuario eliminado", "success");
                cargarUsuarios();

            })
            .catch(error => {

                Swal.fire("Error", "No se pudo eliminar el usuario", "error");

            });

        }


        if (e.target.classList.contains("btn-editar")) {

            const id = Number(e.target.dataset.id);

            const user = users.find(user => user.id === id);

            if(!user) return;

            usuarioEditando = id;

            document.getElementById("editNombre").value = user.nombre;
            document.getElementById("editApellidos").value = user.apellidos;
            document.getElementById("editTelefono").value = user.telefono;
            document.getElementById("editEmail").value = user.email;
            document.getElementById("editSexo").value = user.sexo;

            document.getElementById("formEditar").style.display = "block";

        }

    });


    async function cargarUsuarios(){

        try{

            const response = await fetch("ws/getUsuario.php");

            if(!response.ok){
                throw new Error("Error al cargar usuarios");
            }

            const data = await response.json();
            users = data.data;

            pintarTabla();

        }catch(error){

            Swal.fire("Error", "No se pudieron cargar los usuarios", "error");

        }

    }


    cargarUsuarios();


    document.getElementById("btnGuardar").addEventListener("click", () => {

        const user = {

            id: usuarioEditando,
            nombre: document.getElementById("editNombre").value,
            apellidos: document.getElementById("editApellidos").value,
            telefono: document.getElementById("editTelefono").value,
            email: document.getElementById("editEmail").value,
            sexo: document.getElementById("editSexo").value

        };

        fetch("ws/modificarUsuario.php", {

            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(user)

        })
        .then(res => res.json())
        .then(data => {

            Swal.fire("Correcto", "Usuario actualizado", "success");

            document.getElementById("formEditar").style.display = "none";

            cargarUsuarios();

        })
        .catch(error => {

            Swal.fire("Error", "No se pudo actualizar el usuario", "error");

        });

    });

});