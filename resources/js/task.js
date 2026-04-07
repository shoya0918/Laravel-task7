function openModal(id) {
    document.getElementById('modal').style.display = 'block';
    document.getElementById('deleteForm').action = '/posts/' + id;
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}