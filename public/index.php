<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlantUML Server</title>
</head>

<body>
    <h1>PlantUML Server</h1>

    <table
    id="problems-table"
    border="1"
    style="
        width: 100%;
        max-width: 1200px;
        margin: 20px auto;
        border-collapse: collapse;
    "
>
        <thead>
            <tr>
            <th style="border: 1px solid #999; padding: 8px;">ID</th>
            <th style="border: 1px solid #999; padding: 8px;">Title</th>
            <th style="border: 1px solid #999; padding: 8px;">Theme</th>
            </tr>
        </thead>

        <tbody id="problems-body">

        </tbody>
    </table>
<div
    id="pagination"
    style="
        text-align: center;
        margin: 16px 0 24px;
    "
></div>

<div
    id="problem-page"
    style="
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    "
>
    <h2 id="problem-title"></h2>
    <div
        style="
            display: flex;
            width: 100%;
            height: 500px;
            gap: 16px;
        "
    >
        <div
            id="editor-container"
            style="
                flex: 1;
                height: 100%;
                border: 1px solid #999;
            "
        ></div>

        <div
            id="preview"
            style="
                flex: 1;
                height: 100%;
                border: 1px solid #999;
                padding: 16px;
                overflow: auto;
                box-sizing: border-box;
            "
        >
            ここに図を表示します。
        </div>

        <div
            id="answer"
            style="
                flex: 1;
                height: 100%;
                border: 1px solid #ccc;
                box-sizing: border-box;
            "
        >
            <div>
                <button
                    type="button"
                    id="answer-uml-button"
                >
                    Answer UML
                </button>

                <button
                    type="button"
                    id="answer-code-button"
                >
                    Answer Code
                </button>
            </div>

            <div
                id="answer-content"
                style="
                    padding: 16px;
                    overflow: auto;
                    white-space: pre-wrap;
                    box-sizing: border-box;
                "
            >
                ここに解答を表示します。
            </div>
        </div>
    </div>

    <div style="margin-top: 16px;">
        <button
            type="button"
            id="download-svg-button"
        >
            SVGをダウンロード
        </button>

        <button
            type="button"
            id="download-png-button"
        >
            PNGをダウンロード
        </button>

        <button
            type="button"
            id="download-txt-button"
        >
            TXTをダウンロード
        </button>
    </div>

    <button
        id="back-button"
        type="button"
        style="margin-top: 16px;"
    >
        戻る
    </button>
</div>

    <script src="https://cdn.jsdelivr.net/npm/plantuml-encoder/dist/plantuml-encoder.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.52.2/min/vs/loader.min.js"></script>

    <script>
        require.config({
            paths: {
                vs: "https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.52.2/min/vs"
            }
        });

        require(["vs/editor/editor.main"], function () {
    const editor = monaco.editor.create(
        document.getElementById("editor-container"),
        {
            value:
`@startuml
User -> System: Test
@enduml`,
            language: "plaintext",
            theme: "vs",
            automaticLayout: true,
            minimap: {
                enabled: false
            }
        }
    );

    const problemsTable =
        document.getElementById("problems-table");

    const problemPage =
        document.getElementById("problem-page");

    problemPage.style.display = "none";


    const answerUMLButton =
        document.getElementById("answer-uml-button");

    const answerCodeButton =
        document.getElementById("answer-code-button");

    const answerContent =
        document.getElementById("answer-content");

    const backButton =
        document.getElementById("back-button");

    const downloadSVGButton =
        document.getElementById("download-svg-button");

    const downloadPNGButton =
        document.getElementById("download-png-button");

    const downloadTXTButton =
        document.getElementById("download-txt-button");

    const problemTitle =
        document.getElementById("problem-title");

    let currentProblem = null;

const problemsBody =
    document.getElementById("problems-body");

const pagination =
    document.getElementById("pagination");

const problemsPerPage = 5;

let allProblems = [];
let currentPage = 1;

fetch("data/problems.json")
    .then(function (response) {
        if (!response.ok) {
            throw new Error(
                "問題データの取得に失敗しました。"
            );
        }

        return response.json();
    })
    .then(function (problems) {
        allProblems = problems;

        renderProblems(currentPage);
        renderPagination();
    })
    .catch(function (error) {
        problemsBody.innerHTML = `
            <tr>
                <td colspan="3">
                    ${error.message}
                </td>
            </tr>
        `;

        console.error(error);
    });

function renderProblems(page) {
    problemsBody.innerHTML = "";

    const startIndex =
        (page - 1) * problemsPerPage;

    const endIndex =
        startIndex + problemsPerPage;

    const problemsOnPage =
        allProblems.slice(startIndex, endIndex);

    problemsOnPage.forEach(function (problem) {
        const row =
            document.createElement("tr");

        row.style.cursor = "pointer";

        row.innerHTML = `
            <td style="border: 1px solid #999; padding: 8px;">
                ${problem.id}
            </td>

            <td style="border: 1px solid #999; padding: 8px;">
                ${problem.title}
            </td>

            <td style="border: 1px solid #999; padding: 8px;">
                ${problem.theme}
            </td>
        `;

        row.addEventListener("click", function () {
            currentProblem = problem;

            problemsTable.style.display = "none";
            pagination.style.display = "none";
            problemPage.style.display = "block";

            problemTitle.textContent =
                `ID:${problem.id} ${problem.title}`;

            answerContent.textContent =
                "ここに解答を表示します。";

            editor.setValue(problem.uml);
        });

        problemsBody.appendChild(row);
    });
}

function renderPagination() {
    pagination.innerHTML = "";

    const totalPages =
        Math.ceil(
            allProblems.length / problemsPerPage
        );

    for (
        let page = 1;
        page <= totalPages;
        page++
    ) {
        const button =
            document.createElement("button");

        button.type = "button";
        button.textContent = page;
        button.style.margin = "0 4px";

        if (page === currentPage) {
            button.disabled = true;
        }

        button.addEventListener(
            "click",
            function () {
                currentPage = page;

                renderProblems(currentPage);
                renderPagination();
            }
        );

        pagination.appendChild(button);
    }
}

function downloadDiagram(format) {
    const plantUMLText = editor.getValue();

    const encoded =
        plantumlEncoder.encode(plantUMLText);

    const downloadUrl =
        `https://www.plantuml.com/plantuml/${format}/${encoded}`;

    const link =
        document.createElement("a");

    link.href = downloadUrl;
    link.download = `diagram.${format}`;
    link.target = "_blank";

    document.body.appendChild(link);

    link.click();

    document.body.removeChild(link);
}

    function updatePreview() {
        const plantUMLText = editor.getValue();

        const encoded =
            plantumlEncoder.encode(plantUMLText);

        const imageUrl =
            "https://www.plantuml.com/plantuml/svg/" + encoded;

        document.getElementById("preview").innerHTML =
            `<img
                src="${imageUrl}"
                alt="PlantUML diagram"
                style="max-width: 100%;"
            >`;
    }

    updatePreview();

    editor.onDidChangeModelContent(function () {
        updatePreview();
    });

    answerUMLButton.addEventListener("click", function () {

        if (currentProblem === null) {
            answerContent.textContent =
                "先に問題を選択してください。";
            return;
        }

        const encodedAnswer =
            plantumlEncoder.encode(currentProblem.uml);

        const answerImageUrl =
            "https://www.plantuml.com/plantuml/svg/" + encodedAnswer;

        answerContent.innerHTML =
            `<img
                src="${answerImageUrl}"
                alt="Answer UML diagram"
                style="max-width: 100%;"
            >`;
    });

    answerCodeButton.addEventListener("click", function () {

        if (currentProblem === null) {
            answerContent.textContent =
                "先に問題を選択してください。";
            return;
        }

        answerContent.textContent = currentProblem.uml;
    });

    downloadSVGButton.addEventListener(
        "click",
        function () {
            downloadDiagram("svg");
        }
    );

    downloadPNGButton.addEventListener(
        "click",
        function () {
            downloadDiagram("png");
        }
    );

    downloadTXTButton.addEventListener(
        "click",
        function () {
            downloadDiagram("txt");
        }
    );

    backButton.addEventListener("click", function () {
        problemPage.style.display = "none";

        problemsTable.style.display = "table";
        pagination.style.display = "block";
    });

});
    </script>
</body>
</html>