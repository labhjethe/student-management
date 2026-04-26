const form = document.querySelector('#studentForm');
const searchInput = document.querySelector('#searchInput');
const courseFilter = document.querySelector('#courseFilter');
const tableRows = Array.from(document.querySelectorAll('#studentTable tr'));
const visibleCount = document.querySelector('#visibleCount');

if (form) {
    form.addEventListener('submit', (event) => {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        form.classList.add('was-validated');
    });
}

document.querySelectorAll('.delete-link').forEach((link) => {
    link.addEventListener('click', (event) => {
        const confirmed = window.confirm('Are you sure you want to delete this student record?');
        if (!confirmed) {
            event.preventDefault();
        }
    });
});

function filterRows() {
    const query = searchInput.value.toLowerCase();
    const course = courseFilter.value;
    let count = 0;

    tableRows.forEach((row) => {
        const matchesSearch = row.innerText.toLowerCase().includes(query);
        const matchesCourse = !course || row.dataset.course === course;
        const shouldShow = matchesSearch && matchesCourse;

        row.classList.toggle('d-none', !shouldShow);
        if (shouldShow) {
            count += 1;
        }
    });

    visibleCount.textContent = count;
}

if (searchInput && courseFilter) {
    searchInput.addEventListener('input', filterRows);
    courseFilter.addEventListener('change', filterRows);
}
