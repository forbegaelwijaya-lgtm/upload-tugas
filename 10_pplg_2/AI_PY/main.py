import google.generativeai as genai

#ambil model 
model = genai.GenerativeModel("gemini-3-flash-preview")

#menggunakan key API sendiri
genai.configure(api_key="AIzaSyBWST_IdYEorhCEOPWB7s6O7LTYy9y34d8")

# pertanyaan
ask = input("mau tanya apa?")

# mengolah isi dari pertanyaan
response = model.generate_content(ask)

# Output
print(response.text)