import google.generativeai as genai

#ambil model 
genai.GenerativeModel("gemini-1.5-flash")

#menggunakan key API sendiri
genai.configure(api_key = "AIzaSyAn-pHunsSryBr56WLIlOOMOB86tRjrVV0")

#pertanyaan
ask = input("mau tanya apa?")
response = model.generate_content(ask)

#output
print(respone.text)
