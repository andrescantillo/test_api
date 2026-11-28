const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
}[char]));

const bodyTablesEmployees = document.querySelector('#bodyTablesEmployees');

$('#listEmployees').DataTable({
    responsive: true,
}); 

const getEmployees = () => { 
    let accessToken = 'Bearer ' + sessionStorage.getItem('access_token').replace(/["']/g, "");

    fetch("http://127.0.0.1:8000/api/employees?per_page=100", {
        method: "GET",
        headers : {
            "Authorization" :  accessToken,
            "Accept" : "application/json"
        }
    }).then((response) => {
        if (response.status == 401) {
            sessionStorage.clear();
            window.location.href = "index.html";
        }
        return response.json();
    }).then((response) => {
        let listAllEmployees = response.data;
        let html = '';

        listAllEmployees.forEach(employee => {
            const {first_name,last_name,document,phone,address,birthday,id} = employee;
            html += `<tr>
                <td>${escapeHtml(id)}</td>
                <td>${escapeHtml(first_name)}</td>
                <td>${escapeHtml(last_name)}</td>
                <td class="text-end">${escapeHtml(document)}</td>
                <td class="text-end">${escapeHtml(phone)}</td>
                <td>${escapeHtml(address)}</td>
                <td>${escapeHtml(birthday)}</td>
            </tr>`;
        });

        bodyTablesEmployees.innerHTML = html;
    })

}

getEmployees();