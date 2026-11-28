const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
}[char]));

const bodyTablesCompanies = document.querySelector('#bodyTablesCompanies');

$('#listCompanies').DataTable({
    responsive: true,
}); 

const getCompanies = () => { 
    let accessToken = 'Bearer ' + sessionStorage.getItem('access_token').replace(/["']/g, "");

    fetch("http://127.0.0.1:8000/api/companies?per_page=100", {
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
        let listAllCompanies = response.data;
        let html = '';

        listAllCompanies.forEach(company => {
            const {name,nit,phone, address,id} = company;
            html += `<tr>
                <td>${escapeHtml(id)}</td>
                <td>${escapeHtml(name)}</td>
                <td class="text-end">${escapeHtml(nit)}</td>
                <td class="text-end">${escapeHtml(phone)}</td>
                <td>${escapeHtml(address)}</td>
            </tr>`;
        });

        bodyTablesCompanies.innerHTML = html;
    })

}

getCompanies();