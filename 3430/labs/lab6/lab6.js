"use strict";
let results = document.getElementById("results");
var Year;
(function (Year) {
    Year[Year["First"] = 1] = "First";
    Year[Year["Second"] = 2] = "Second";
    Year[Year["Third"] = 3] = "Third";
    Year[Year["Fourth"] = 4] = "Fourth";
})(Year || (Year = {}));
// Search function
function search(term, students) {
    if (typeof term === "number") {
        return students.find((student) => student.id === term);
    }
    else {
        return students.find((student) => student.name === term);
    }
}
/******************************************/
//            Part B
/******************************************/
// Note: the ? allows (in Typescript) for the fact that
// getElementById could return null
document.getElementById("partb")?.addEventListener("click", () => {
    let name = "Neema";
    let id = 810436;
    results.innerText = `${name} has student number ${id}.`;
});
/******************************************/
//            Part C
/******************************************/
document.getElementById("partc")?.addEventListener("click", () => {
    let name = "Neema";
    let id = 810436;
    let currentYear = Year.Fourth;
    let tuition = "Domestic";
    let grades = [
        ["COIS1010", 92],
        ["COIS3430", 88],
    ];
    results.innerText =
        `${name} has student number ${id}. ` +
            `They are in year ${currentYear} of their studies, ` +
            `pay ${tuition} tuition, and got ${grades[1][1]} in ${grades[1][0]}.`;
});
/******************************************/
//            Part D
/******************************************/
document.getElementById("partd")?.addEventListener("click", () => {
    let student1 = {
        name: "Neema",
        id: 810436,
        currentYear: Year.Fourth,
        tuition: "Domestic",
        grades: [
            ["COIS1010", 92],
            ["COIS3430", 88],
        ],
    };
    let student2 = {
        name: "Alex",
        id: 7654321,
        currentYear: Year.Third,
        tuition: "International",
        grades: [
            ["COIS1020", 85],
            ["COIS3430", 90],
        ],
        scholarship: "Academic Excellence Scholarship",
    };
    console.log(student1);
    console.log(student2);
    results.innerText = "Student objects created. Check the console.";
});
/******************************************/
//            Part E
/******************************************/
document.getElementById("parte")?.addEventListener("click", () => {
    let student1 = {
        name: "Neema",
        id: 810436,
        currentYear: Year.Fourth,
        tuition: "Domestic",
        grades: [
            ["COIS1010", 92],
            ["COIS3430", 88],
        ],
    };
    let student2 = {
        name: "Alex",
        id: 7654321,
        currentYear: Year.Third,
        tuition: "International",
        grades: [
            ["COIS1020", 85],
            ["COIS3430", 90],
        ],
        scholarship: "Academic Excellence Scholarship",
    };
    let students = [student1, student2];
    let output = "";
    // Search using student ID
    let foundById = search(810436, students);
    if (foundById !== undefined) {
        output += `${foundById.name} has student number ${foundById.id}.\n`;
    }
    else {
        output += "This student couldn't be found.\n";
    }
    // Search using student name
    let foundByName = search("Alex", students);
    if (foundByName !== undefined) {
        output += `${foundByName.name} has student number ${foundByName.id}.\n`;
    }
    else {
        output += "This student couldn't be found.\n";
    }
    // Search for a student who doesn't exist
    let notFound = search("Taylor", students);
    if (notFound !== undefined) {
        output += `${notFound.name} has student number ${notFound.id}.\n`;
    }
    else {
        output += "This student couldn't be found.\n";
    }
    results.innerText = output;
});
