// Get Started button
const startButton = document.getElementById("startButton");

if (startButton) {
    startButton.addEventListener("click", function() {
        alert("Welcome to SANO Daycare! We are happy to have you.");
    });
}


// Contact form
const contactForm = document.getElementById("contactForm");

if (contactForm) {
    contactForm.addEventListener("submit", function(event) {
        event.preventDefault();

        const parentName = document.getElementById("parentName").value;
        const email = document.getElementById("email").value;
        const phone = document.getElementById("phone").value;
        const message = document.getElementById("message").value;

        if (parentName === "" || email === "" ||
            phone === "" || message === "") {

            alert("Please complete all the fields.");

        } else {
            alert("Thank you, " + parentName +
                  "! Your message has been received.");

            contactForm.reset();
        }
    });
}


// Live Child Search using Fetch API
document.addEventListener("DOMContentLoaded", function() {

    const childSearch = document.getElementById("childSearch");
    const searchResults = document.getElementById("searchResults");

    if (!childSearch || !searchResults) {
        console.log("Child search elements not found.");
        return;
    }

    console.log("Child search is ready!");

    childSearch.addEventListener("input", function() {

        const keyword = childSearch.value.trim();

        fetch("/online_daycare/public/api/children.php?q=" + encodeURIComponent(keyword))

            .then(response => response.json())

            .then(result => {

                searchResults.innerHTML = "";

                if (!result.success) {
                    searchResults.textContent = result.message;
                    return;
                }

                if (result.data.length === 0) {
                    searchResults.textContent = "No children found.";
                    return;
                }

                const table = document.createElement("table");

                const header = document.createElement("tr");

                ["Child ID", "Full Name", "Date of Birth", "Gender"].forEach(title => {
                    const th = document.createElement("th");
                    th.textContent = title;
                    header.appendChild(th);
                });

                table.appendChild(header);

                result.data.forEach(child => {

                    const row = document.createElement("tr");

                    [child.child_id, child.full_name, child.date_of_birth, child.gender]
                        .forEach(value => {

                            const td = document.createElement("td");
                            td.textContent = value;
                            row.appendChild(td);

                        });

                    table.appendChild(row);

                });

                searchResults.appendChild(table);

            })

            .catch(error => {
                console.error(error);
                searchResults.textContent = "Unable to search children.";
            });

    });

});

console.log("SANO Daycare JavaScript is connected!");