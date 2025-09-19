document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.getElementById('membersTableBody');
    const form = document.getElementById('memberForm');
    const addBtn = document.getElementById('addMemberBtn');
    const modal = document.getElementById('memberModal');
    let plans = [];

    async function fetchPlans() {
        const response = await fetch('api/plans_api.php');
        plans = await response.json();
        const planSelect = document.getElementById('plan_id');
        planSelect.innerHTML = plans.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
    }

    async function fetchMembers() {
        try {
            const response = await fetch('api/members_api.php');
            const members = await response.json();
            renderMembers(members);
        } catch (error) {
            console.error('Error fetching members:', error);
        }
    }

    function renderMembers(members) {
        tableBody.innerHTML = '';
        members.forEach(member => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${member.id}</td>
                <td>${member.name}</td>
                <td>${member.email || ''}</td>
                <td>${member.phone || ''}</td>
                <td>${member.plan_name || 'N/A'}</td>
                <td>
                    <button class="btn btn-sm edit-btn" data-id="${member.id}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="${member.id}">Delete</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    }

    function resetForm() {
        form.reset();
        document.getElementById('memberId').value = '';
    }

    addBtn.addEventListener('click', () => {
        resetForm();
        showModal('memberModal');
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const memberId = document.getElementById('memberId').value;
        const member = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            dob: document.getElementById('dob').value,
            gender: document.getElementById('gender').value,
            plan_id: document.getElementById('plan_id').value,
            address: document.getElementById('address').value
        };

        if (memberId) {
            member.id = memberId;
            await fetch('api/members_api.php', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(member)
            });
        } else {
            await fetch('api/members_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(member)
            });
        }
        hideModal('memberModal');
        fetchMembers();
    });

    tableBody.addEventListener('click', async (e) => {
        if (e.target.classList.contains('delete-btn')) {
            if (confirm('Are you sure you want to delete this member?')) {
                const id = e.target.getAttribute('data-id');
                await fetch(`api/members_api.php?id=${id}`, { method: 'DELETE' });
                fetchMembers();
            }
        } else if (e.target.classList.contains('edit-btn')) {
            const id = e.target.getAttribute('data-id');
            const response = await fetch('api/members_api.php');
            const members = await response.json();
            const member = members.find(m => m.id == id);
            document.getElementById('memberId').value = member.id;
            document.getElementById('name').value = member.name;
            document.getElementById('email').value = member.email;
            document.getElementById('phone').value = member.phone;
            document.getElementById('dob').value = member.dob;
            document.getElementById('gender').value = member.gender;
            document.getElementById('plan_id').value = member.plan_id;
            document.getElementById('address').value = member.address;
            showModal('memberModal');
        }
    });

    fetchPlans();
    fetchMembers();
});