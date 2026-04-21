def diagnosa(demam, batuk, pilek, nyeri_otot, mual, sesak, bintik_merah):

    if demam == "ya" and batuk == "ya" and pilek == "ya" and sesak == "tidak":
        return "Kemungkinan Anda terkena Flu biasa."

    elif demam == "ya" and nyeri_otot == "ya" and mual == "ya" and bintik_merah == "ya":
        return "Kemungkin Anda terkena Demam Berdarah Yah."

    elif demam == "ya" and batuk == "ya" and sesak == "ya":
        return "Kemungkin Anda terkena COVID-19."

    else:
        return "Gejala tidak sesuai dengan data penyakit yang ada di sistem."
