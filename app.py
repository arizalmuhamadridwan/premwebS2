import streamlit as st
import pandas as pd

st.title("Dashboard Penjualan harian kantin")
file = st.sidebar.file_uploader(
    "Unggah CSV", type="csv")

if file is not None:
    df = pd.read_csv(file)
    prodi = st.sidebar.selectbox(
        "kategori", df["kategori"].unique())
    data = df[df["kategori"] == prodi]
    kol1, kol2 = st.columns(2)
    kol1.metric("Jumlah jajanan", len(data))
    rata = round(data["jumlah laku"].mean(), 1)
    kol2.metric("Rata-rata laku", rata)

    tab1, tab2 = st.tabs(["Tabel", "Grafik"])
    tab1.dataframe(data)
    tab2.bar_chart(data, x="nama jajan", y="jumlah laku")
else:
    st.info("Unggah CSV: nama jajan, kategori, jumlah laku")
