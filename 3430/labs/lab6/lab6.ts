let results = document.getElementById("results") as HTMLElement;

/***************************************************/
// Define Advanced Types and Search function here
/***************************************************/

/******************************************/
//            Part B
/******************************************/

// Note: the ? allows (in Typescript) for the fact that
// getElementById could return null
document.getElementById("partb")?.addEventListener("click", () => {});

/******************************************/
//            Part C
/******************************************/

document.getElementById("partc")?.addEventListener("click", () => {});
// Advanced types
type Grade = [string, number];
enum Year {

    First = 1,

    Second,

    Third,

    Fourth

}
type FeeType = "Domestic" | "International";

/******************************************/
//            Part D
/******************************************/
// interface
document.getElementById("partd")?.addEventListener("click", () => {});
interface Student {

    name: string;

    readonly id: number;

    currentYear: Year;

    tuition: FeeType;

    grades: Grade[];

    scholarship?: string;
}
/******************************************/
//            Part E
/******************************************/

document.getElementById("parte")?.addEventListener("click", () => {});
// search function


// Part E: Search Function

function search(term: number | string, students: Student[]): Student | undefined {

    if (typeof term === "number") {

        return students.find((student: Student): boolean => student.id === term);

    } else {

        return students.find((student: Student): boolean => student.name === term);

    }

}


/******************************************/

// Part B

/******************************************/

document.getElementById("partb")?.addEventListener("click", (): void => {

    let name: string = "Neema";

    let id: number = 1234567;

    results.innerText = `${name} has student number ${id}.`;

});

/******************************************/

// Part C

/******************************************/

document.getElementById("partc")?.addEventListener("click", (): void => {

    let name: string = "Neema";

    let id: number = 1234567;

    let currentYear: Year = Year.Fourth;

    let tuition: FeeType = "Domestic";

    let grades: Grade[] = [

        ["COIS1010", 92],

        ["COIS3430", 88]

    ];

    results.innerText =

        `${name} has student number ${id}. ` +

        `They are in year ${currentYear} of their studies, ` +

        `pay ${tuition} tuition, and got ${grades[1]![1]} in ${grades[1]![0]}.`;

});

/******************************************/

// Part D

/******************************************/

document.getElementById("partd")?.addEventListener("click", (): void => {

    let student1: Student = {

        name: "Neema",

        id: 1234567,

        currentYear: Year.Fourth,

        tuition: "Domestic",

        grades: [

            ["COIS1010", 92],

            ["COIS3430", 88]

        ]

    };

    let student2: Student = {

        name: "Alex",

        id: 7654321,

        currentYear: Year.Third,

        tuition: "International",

        grades: [

            ["COIS1020", 85],

            ["COIS3430", 90]

        ],

        scholarship: "Academic Excellence Scholarship"

    };

    console.log(student1);

    console.log(student2);

    results.innerText = "Student objects created. Check the console.";

});

/******************************************/

// Part E

/******************************************/

document.getElementById("parte")?.addEventListener("click", (): void => {

    let student1: Student = {

        name: "Neema",

        id: 1234567,

        currentYear: Year.Fourth,

        tuition: "Domestic",

        grades: [

            ["COIS1010", 92],

            ["COIS3430", 88]

        ]

    };

    let student2: Student = {

        name: "Alex",

        id: 7654321,

        currentYear: Year.Third,

        tuition: "International",

        grades: [

            ["COIS1020", 85],

            ["COIS3430", 90]

        ],

        scholarship: "Academic Excellence Scholarship"

    };

    let students: Student[] = [student1, student2];

    // Search using student ID

    let foundById: Student | undefined = search(1234567, students);

    if (foundById !== undefined) {

        results.innerText =

            `${foundById.name} has student number ${foundById.id}.`;

    } else {

        results.innerText = "This student couldn't be found";

    }

    // Search using student name

    let foundByName: Student | undefined = search("Alex", students);

    if (foundByName !== undefined) {

        results.innerText =

            `${foundByName.name} has student number ${foundByName.id}.`;

    } else {

        results.innerText = "This student couldn't be found";

    }

    // Search for a student who doesn't exist

    let notFound: Student | undefined = search("Taylor", students);

    if (notFound !== undefined) {

        results.innerText =

            `${notFound.name} has student number ${notFound.id}.`;

    } else {

        results.innerText = "This student couldn't be found";
    }
});
