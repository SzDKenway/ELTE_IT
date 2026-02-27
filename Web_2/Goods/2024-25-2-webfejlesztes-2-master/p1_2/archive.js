function gyumolcsIdAlapjan(id) {
    switch (gyumolcsok[id]) {
        case 'alma':
            return 'Ez biza alma.'
        case 'korte':
            return 'Ez biza korte.'
        case 'szilva':
            return 'Ez biza szilva.'
        default:
            return 'Ez biza ananász.'
    }
}

if (gyumolcsok[1] == 'alma') {
    console.log('Ez nem körte.')
} else if (gyumolcsok[2] == 'szilva') {
    console.log('Ez biza szilva.')
} else {
    console.log('Ez biza  körte.')
}

for (let index = 0; index < gyumolcsok.length; index++) {
    console.log(gyumolcsIdAlapjan(index))
}

for (const gyumi of gyumolcsok) {
    console.log(gyumi)
}