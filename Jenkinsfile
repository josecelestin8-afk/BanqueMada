
pipeline {
    agent any

    // Detection automatique des modifications GitHub
    triggers {
        pollSCM('H/2 * * * *')
    }

    environment {
        APP_DIR = '/opt/banquemada'
        UBUNTU_HOST = '192.168.10.200'
        SSH_CREDENTIALS = 'ubuntu-ssh'
    }

    options {
        timestamps()
        disableConcurrentBuilds()
    }

    stages {

        stage('Checkout GitHub') {
            steps {
                git branch: 'main',
                    url: 'https://github.com/josecelestin8-afk/BanqueMada.git'
            }
        }

        stage('Verification du projet') {
            steps {
                sh '''
                    echo "Verification des fichiers..."

                    test -f compose.yaml
                    test -f Dockerfile.frontend
                    test -f backend/Dockerfile
                    test -f backend/banque_db.sql
                    test -f Jenkinsfile
                    test -d src

                    echo "Verification terminee."
                '''
            }
        }

        stage('Preparation du serveur Ubuntu') {
            steps {
                sshagent(credentials: [SSH_CREDENTIALS]) {
                    sh '''
                        ssh -o StrictHostKeyChecking=accept-new \
                        univtol@$UBUNTU_HOST \
                        "sudo mkdir -p $APP_DIR &&
                         sudo chown univtol:univtol $APP_DIR"
                    '''
                }
            }
        }

        stage('Transfert des fichiers') {
            steps {
                sshagent(credentials: [SSH_CREDENTIALS]) {
                    sh '''
                        rsync -az --delete \
                        --exclude='.git' \
                        ./ univtol@$UBUNTU_HOST:$APP_DIR/

                        echo "Transfert termine."
                    '''
                }
            }
        }

        stage('Deploiement Docker') {
            steps {
                sshagent(credentials: [SSH_CREDENTIALS]) {
                    sh '''
                        ssh univtol@$UBUNTU_HOST \
                        "cd $APP_DIR &&
                         docker compose up -d --build"
                    '''
                }
            }
        }

        stage('Verification des conteneurs') {
            steps {
                sshagent(credentials: [SSH_CREDENTIALS]) {
                    sh '''
                        ssh univtol@$UBUNTU_HOST \
                        "cd $APP_DIR &&
                         docker compose ps"
                    '''
                }
            }
        }
    }

    post {
        success {
            echo 'BanqueMada deploye avec succes !'
        }

        failure {
            echo 'Echec du deploiement BanqueMada.'
        }

        always {
            echo 'Fin du pipeline CI/CD BanqueMada.'
        }
    }
}
