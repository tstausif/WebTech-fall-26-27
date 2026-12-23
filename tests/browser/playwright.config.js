// How to run: see "Test" in README.md. Uses the installed Microsoft Edge.
const { tmpdir } = require("node:os");
module.exports = {
    fullyParallel: true, workers: 4, timeout: 25000, reporter: "list",
    globalTeardown: "./teardown.js", outputDir: tmpdir() + "/smartfit-browser-tests",
    use: {
        baseURL: "http://localhost/smartfit/", channel: "msedge", screenshot: "only-on-failure",
        viewport: { width: 1000, height: 1000 }, actionTimeout: 5000
    }
};
