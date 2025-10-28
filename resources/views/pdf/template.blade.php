<!DOCTYPE html>
<html lang="ne">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF-Format</title>
</head>

<body>
    <header>
        <table width="100%" style="border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td style="width: 20%; text-align: left;">
                    <img src="{{ public_path('Emblem_of_Nepal.jpg') }}" alt="Logo" style="width: 80px; height: 80px;">
                </td>
                <td style="width: 60%; text-align: center;">
                    <div style="font-family: 'kalimati', sans-serif; font-size: 28px; font-weight: bold; color: red;">
                        कृषि मौसम सल्लाह बुलेटिन</div>
                    <div
                        style="font-family: 'Arial', sans-serif; font-size: 16px; font-weight: bold; letter-spacing: 3px;">
                        [Agro-met Advisory
                        Bulletin]
                    </div>
                    <br>
                    <div style="font-size: 14px; font-weight: bold; margin-top: 5px;">
                        नेपाल कृषि अनुसन्धान परिषद्, राष्ट्रिय कृषि वातावरण अनुसन्धान<br>
                        केन्द्रद्वारा जल तथा मौसम विज्ञान विभागसँगको सहयोगमा जारी
                    </div>
                </td>
                <td style="width: 20%; text-align: right;">
                    <img src="{{ public_path('original-narc.jpg') }}" alt="Logo" style="width: 80px; height: 80px;">
                </td>
            </tr>
        </table>
    </header>

    <!-- Banner -->
    <div
        style="border: 1px solid rgb(18, 0, 69); display: flex; justify-content: space-between; 
        padding: 10px; color: red; font-weight: 500; font-size: 20px; 
        background: linear-gradient(to bottom, #ffffff, #85b28e); margin-bottom: 20px;">
        <div style="flex: 1; text-align: left;">वर्ष-९, अंक-१</div>
        <div style="flex: 1; text-align: center;">अवधि: १-७ बैसाख, २०८०</div>
        <div style="flex: 1; text-align: right;">१ बैसाख, २०८०</div>
    </div>

    <!-- Content -->
    <div style="padding: 10px; text-align: left;">
        <div style="font-size: 20px; font-weight: 500; color: rgb(5, 148, 5); margin-bottom: 10px;">
        </div>
        {!! $description !!}

    </div>

</body>

</html>
