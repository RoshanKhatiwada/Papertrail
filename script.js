"use strict";
const form = document.getElementById("convert-form");
const input = document.getElementById("file");
const zone = document.getElementById("dropzone");
const row = document.getElementById("file-row");
const status = document.getElementById("status");
const paper = document.getElementById("paper-content");
const tag = document.getElementById("preview-tag");
const caption = document.getElementById("preview-caption");
const button = document.getElementById("convert-button");
const actions = document.getElementById("download-actions");
const download = document.getElementById("download-link");
const openLink = document.getElementById("open-link");
const sample = paper.innerHTML;
let selected = null,
  pdfUrl = null,
  busy = false,
  revision = 0;
function message(text, success = false) {
  status.textContent = text;
  status.classList.toggle("success", success);
  status.hidden = !text;
}
function clearDownload() {
  if (pdfUrl) URL.revokeObjectURL(pdfUrl);
  pdfUrl = null;
  actions.hidden = true;
  download.removeAttribute("href");
  openLink.removeAttribute("href");
}
function reset() {
  revision++;
  selected = null;
  input.value = "";
  row.hidden = true;
  paper.innerHTML = sample;
  tag.textContent = "SAMPLE";
  caption.textContent =
    "Illustrative text preview · PDF pagination may differ.";
  clearDownload();
  message("");
}
async function choose(file) {
  reset();
  if (!file) return;
  if (!/\.txt$/i.test(file.name)) {
    message("Please select a .txt file.");
    return;
  }
  if (!file.size || file.size >= 10000000) {
    message("Choose a non-empty text file smaller than 10 MB.");
    return;
  }
  selected = file;
  const current = revision;
  document.getElementById("file-name").textContent = file.name;
  document.getElementById("file-size").textContent =
    file.size < 1024
      ? file.size + " bytes"
      : (file.size / 1024).toFixed(1) + " KiB";
  row.hidden = false;
  tag.textContent = "YOUR TEXT";
  try {
    const text = await file.slice(0, 16000).text();
    if (current !== revision) return;
    const pre = document.createElement("pre");
    pre.textContent = text;
    paper.replaceChildren(pre);
    caption.textContent =
      file.size > 16000
        ? "Preview shows the beginning of your file · full text is converted."
        : "Text preview · PDF pagination and layout may differ.";
  } catch {
    if (current === revision)
      message("Preview unavailable. Try selecting the file again.");
  }
}
input.addEventListener("change", () => choose(input.files[0]));
for (const name of ["dragenter", "dragover"])
  zone.addEventListener(name, (event) => {
    event.preventDefault();
    if (!busy) zone.classList.add("dragging");
  });
for (const name of ["dragleave", "drop"])
  zone.addEventListener(name, (event) => {
    event.preventDefault();
    zone.classList.remove("dragging");
  });
zone.addEventListener("drop", (event) => {
  if (!busy) choose(event.dataTransfer.files[0]);
});
document.getElementById("remove-file").addEventListener("click", () => {
  if (!busy) reset();
});
// The native form remains functional without JavaScript. With JS, use the selected file directly.
form.noValidate = true;
form.addEventListener("submit", async (event) => {
  event.preventDefault();
  if (busy) return;
  if (!selected) {
    message("Select a text file before converting.");
    input.focus();
    return;
  }
  clearDownload();
  busy = true;
  button.disabled = true;
  input.disabled = true;
  document.getElementById("remove-file").disabled = true;
  button.firstElementChild.textContent = "Converting…";
  message("Preparing your PDF…");
  const file = selected;
  try {
    const data = new FormData();
    data.append("file", file, file.name);
    const response = await fetch(form.action, { method: "POST", body: data });
    const type = response.headers.get("content-type") || "";
    if (!response.ok || !type.toLowerCase().includes("application/pdf")) {
      const text = await response.text();
      throw new Error(
        type.includes("text/plain")
          ? text.slice(0, 300)
          : "The server could not return a PDF. Check the PHP setup and try again.",
      );
    }
    const blob = await response.blob();
    pdfUrl = URL.createObjectURL(blob);
    download.href = pdfUrl;
    download.download = file.name.replace(/\.txt$/i, "") + ".pdf";
    openLink.href = pdfUrl;
    actions.hidden = false;
    message("Your PDF is ready to download.", true);
  } catch (error) {
    message(error.message || "Conversion failed. Please try again.");
  } finally {
    busy = false;
    input.disabled = false;
    button.disabled = false;
    document.getElementById("remove-file").disabled = false;
    button.firstElementChild.textContent = "Convert to PDF";
  }
});
window.addEventListener("pagehide", (event) => {
  if (!event.persisted && pdfUrl) URL.revokeObjectURL(pdfUrl);
});
