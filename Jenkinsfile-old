node {

        def remote = [:]
        remote.name = "Ambiente QA"
        remote.host = "172.17.8.12"
        remote.allowAnyHosts = true

        withCredentials([usernamePassword(credentialsId: 'servers-montechelo', passwordVariable: 'PASS_SERVERS', usernameVariable: 'USER_SERVERS')]) {

        remote.user = "${USER_SERVERS}"
        remote.password = "${PASS_SERVERS}"

        stage("Ejecucion Despliegue Backs Ambiente QA -> Sable"){

                echo 'Ejecucion Snapshot Nutanix'
                sshCommand remote: remote, command: "/var/www/mios/./.deploysnap.sh"
                sshCommand remote: remote, command: "cd /var/www/mios/mios-backend/mios-healthv2-cardio && git status && git checkout --force && git pull && php artisan cache:clear"
                echo 'Despliegue Back QA healthv2-cardio'

                }


        }
}
emailext attachLog: true, body: '${DEFAULT_CONTENT}', subject: '${DEFAULT_SUBJECT}', to: '$DEFAULT_RECIPIENTS'
//Comentario
//comentarios
//comentario3:D
