document.addEventListener('DOMContentLoaded', async () => {
    try {
        const response = await fetch('api/dashboard_api.php');
        const data = await response.json();
        document.getElementById('membersCount').textContent = data.members;
        document.getElementById('trainersCount').textContent = data.trainers;
        document.getElementById('equipmentCount').textContent = data.equipment;
        document.getElementById('plansCount').textContent = data.plans;
        document.getElementById('activeMembersCount').textContent = data.activeMembers;
        document.getElementById('maintenanceEquipmentCount').textContent = data.maintenanceEquipment;
        document.getElementById('totalRevenueCount').textContent = data.totalRevenue;
    } catch (error) {
        console.error('Error fetching dashboard data:', error);
    }
});