const fs = require("fs");

const fileName = "mca.txt";

const data = `
Name: divya
Dept: MCA
`;

fs.writeFile(fileName, data, (err) => {
    if (err) {
        console.log(err);
    } else {
        console.log("File created successfully");
    }

    fs.readFile(fileName, "utf8", (err, content) => {
        if (err) {
            console.log(err);
        } else {
            console.log("File Content:");
            console.log(content);
        }
    });
});