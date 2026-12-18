const searchInput = document.getElementById("searchInput");
const facultyFilter = document.getElementById("facultyFilter");
const categoryFilter = document.getElementById("categoryFilter");

function filterWorkshops() {
    const searchValue = searchInput.value.toLowerCase();
    const facultyValue = facultyFilter.value;
    const categoryValue = categoryFilter.value;

    const workshops = document.querySelectorAll(".workshop-card");

    workshops.forEach(function(workshop) {
        const title = workshop.dataset.title.toLowerCase();
        const faculty = workshop.dataset.faculty;
        const category = workshop.dataset.category;

        const matchSearch = title.includes(searchValue);
        const matchFaculty = facultyValue === "" || faculty === facultyValue;
        const matchCategory = categoryValue === "" || category === categoryValue;

        workshop.style.display =
            matchSearch && matchFaculty && matchCategory ? "block" : "none";
    });
}

searchInput.addEventListener("input", filterWorkshops);
facultyFilter.addEventListener("change", filterWorkshops);
categoryFilter.addEventListener("change", filterWorkshops);