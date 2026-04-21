from flask import Flask, request, jsonify
from diagnosa import diagnosa
from gempa import gempa

app = Flask(__name__)

# Route untuk pengecekan API aktif
@app.route('/', methods=['GET'])
def home():
    return "API Python kamu aktif", 200

@app.route('/diagnosa', methods=['POST'])
def diagnosa_route():
    data = request.get_json()

    hasil = diagnosa(
        data.get('demam'),
        data.get('batuk'),
        data.get('pilek'),
        data.get('nyeri_otot'),
        data.get('mual'),
        data.get('sesak'),
        data.get('bintik_merah')
    )

    response = {
        "hasil": hasil,
        "saran": "Segera periksa ke dokter untuk diagnosis lebih lanjut."
    }

    return jsonify(response)

@app.route('/gempa', methods=['POST'])
def gempa_route():
    data = request.get_json() or {}

    # optional: normalize input keys (jika form pakai nama lain)
    # pass langsung ke gempa
    res = gempa(**data)

    # kembalikan hasil + detail (untuk debugging & presentasi)
    return jsonify({
        "hasil": res["hasil"],
        "saran": res["saran"],
        "detail": res["detail"]
    }), 200


if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)