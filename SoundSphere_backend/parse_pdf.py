import PyPDF2

file_path = "API_Documentation (1).pdf"
with open(file_path, "rb") as file:
    reader = PyPDF2.PdfReader(file)
    text = ""
    for page in reader.pages:
        text += page.extract_text() + "\n"
    
with open("api_docs.txt", "w", encoding="utf-8") as out:
    out.write(text)
