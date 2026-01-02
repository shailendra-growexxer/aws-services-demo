<?php

namespace App\Services;

use Aws\S3\S3Client;
use Aws\Sns\SnsClient;
use Aws\Sqs\SqsClient;
use Aws\Ssm\SsmClient;
use Aws\Sfn\SfnClient;
use Aws\Ec2\Ec2Client;
use Aws\Lambda\LambdaClient;
use Aws\DynamoDb\DynamoDbClient;
use Aws\Rds\RdsClient;
use Aws\CloudWatch\CloudWatchClient;
use Aws\Iam\IamClient;
use Aws\Ses\SesClient;
use Aws\CloudFormation\CloudFormationClient;
use Aws\ApiGateway\ApiGatewayClient;
use Aws\CloudFront\CloudFrontClient;
use Aws\Route53\Route53Client;
use Aws\Ecs\EcsClient;
use Aws\SecretsManager\SecretsManagerClient;
use Aws\Kms\KmsClient;
use Aws\CognitoIdentityProvider\CognitoIdentityProviderClient;
use Aws\Rekognition\RekognitionClient;
use Aws\Translate\TranslateClient;
use Aws\Polly\PollyClient;
use Aws\Comprehend\ComprehendClient;
use Aws\Textract\TextractClient;
use Aws\TranscribeService\TranscribeServiceClient;
use Aws\CloudTrail\CloudTrailClient;
use Aws\ElasticLoadBalancing\ElasticLoadBalancingClient;
use Aws\AutoScaling\AutoScalingClient;
use Aws\Glacier\GlacierClient;
use Aws\Redshift\RedshiftClient;
use Aws\ElastiCache\ElastiCacheClient;
use Aws\Kinesis\KinesisClient;
use Aws\EventBridge\EventBridgeClient;
use Aws\Batch\BatchClient;
use Aws\Lightsail\LightsailClient;
use Aws\CodeDeploy\CodeDeployClient;
use Aws\CodePipeline\CodePipelineClient;
use Aws\ElasticsearchService\ElasticsearchServiceClient;
use Aws\S3\Exception\S3Exception;

class AwsDemoService
{
    protected S3Client $s3;
    protected SnsClient $sns;
    protected SqsClient $sqs;
    protected SsmClient $ssm;
    protected SfnClient $stepFunctions;
    protected Ec2Client $ec2;
    protected LambdaClient $lambda;
    protected DynamoDbClient $dynamoDb;
    protected RdsClient $rds;
    protected CloudWatchClient $cloudWatch;
    protected IamClient $iam;
    protected SesClient $ses;
    protected CloudFormationClient $cloudFormation;
    protected ApiGatewayClient $apiGateway;
    protected CloudFrontClient $cloudFront;
    protected Route53Client $route53;
    protected EcsClient $ecs;
    protected SecretsManagerClient $secretsManager;
    protected KmsClient $kms;
    protected CognitoIdentityProviderClient $cognito;
    protected RekognitionClient $rekognition;
    protected TranslateClient $translate;
    protected PollyClient $polly;
    protected ComprehendClient $comprehend;
    protected TextractClient $textract;
    protected TranscribeServiceClient $transcribe;
    protected CloudTrailClient $cloudTrail;
    protected ElasticLoadBalancingClient $elb;
    protected AutoScalingClient $autoScaling;
    protected GlacierClient $glacier;
    protected RedshiftClient $redshift;
    protected ElastiCacheClient $elasticache;
    protected KinesisClient $kinesis;
    protected EventBridgeClient $eventBridge;
    protected BatchClient $batch;
    protected LightsailClient $lightsail;
    protected CodeDeployClient $codeDeploy;
    protected CodePipelineClient $codePipeline;
    protected ElasticsearchServiceClient $elasticsearch;

    public function __construct()
    {
        $config = [
            'version' => 'latest',
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'credentials' => [
                'key' => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
            ],
        ];

        $this->s3 = new S3Client($config);
        $this->sns = new SnsClient($config);
        $this->sqs = new SqsClient($config);
        $this->ssm = new SsmClient($config);
        $this->stepFunctions = new SfnClient($config);
        $this->ec2 = new Ec2Client($config);
        $this->lambda = new LambdaClient($config);
        $this->dynamoDb = new DynamoDbClient($config);
        $this->rds = new RdsClient($config);
        $this->cloudWatch = new CloudWatchClient($config);
        $this->iam = new IamClient($config);
        $this->ses = new SesClient($config);
        $this->cloudFormation = new CloudFormationClient($config);
        $this->apiGateway = new ApiGatewayClient($config);
        $this->cloudFront = new CloudFrontClient($config);
        $this->route53 = new Route53Client($config);
        $this->ecs = new EcsClient($config);
        $this->secretsManager = new SecretsManagerClient($config);
        $this->kms = new KmsClient($config);
        $this->cognito = new CognitoIdentityProviderClient($config);
        $this->rekognition = new RekognitionClient($config);
        $this->translate = new TranslateClient($config);
        $this->polly = new PollyClient($config);
        $this->comprehend = new ComprehendClient($config);
        $this->textract = new TextractClient($config);
        $this->transcribe = new TranscribeServiceClient($config);
        $this->cloudTrail = new CloudTrailClient($config);
        $this->elb = new ElasticLoadBalancingClient($config);
        $this->autoScaling = new AutoScalingClient($config);
        $this->glacier = new GlacierClient($config);
        $this->redshift = new RedshiftClient($config);
        $this->elasticache = new ElastiCacheClient($config);
        $this->kinesis = new KinesisClient($config);
        $this->eventBridge = new EventBridgeClient($config);
        $this->batch = new BatchClient($config);
        $this->lightsail = new LightsailClient($config);
        $this->codeDeploy = new CodeDeployClient($config);
        $this->codePipeline = new CodePipelineClient($config);
        $this->elasticsearch = new ElasticsearchServiceClient($config);
    }

    public function listS3Objects(string $bucket): array
    {
        $result = $this->s3->listObjectsV2([
            'Bucket' => $bucket,
            'MaxKeys' => 20,
        ]);

        return $result['Contents'] ?? [];
    }

    public function putS3Object(string $bucket, string $key, string $body): void
    {
        $this->s3->putObject([
            'Bucket' => $bucket,
            'Key' => $key,
            'Body' => $body,
        ]);
    }

    public function publishSnsMessage(string $topicArn, string $message): ?string
    {
        $result = $this->sns->publish([
            'TopicArn' => $topicArn,
            'Message' => $message,
        ]);

        return $result['MessageId'] ?? null;
    }

    public function sendSqsMessage(string $queueUrl, string $messageBody): ?string
    {
        $result = $this->sqs->sendMessage([
            'QueueUrl' => $queueUrl,
            'MessageBody' => $messageBody,
        ]);

        return $result['MessageId'] ?? null;
    }

    public function getSsmParameter(string $name): ?string
    {
        $result = $this->ssm->getParameter([
            'Name' => $name,
            'WithDecryption' => true,
        ]);

        return $result['Parameter']['Value'] ?? null;
    }

    public function startStateMachine(string $stateMachineArn, array $input): ?string
    {
        $result = $this->stepFunctions->startExecution([
            'stateMachineArn' => $stateMachineArn,
            'input' => json_encode($input),
        ]);

        return $result['executionArn'] ?? null;
    }

    public function listEc2Instances(): array
    {
        $result = $this->ec2->describeInstances();

        $instances = [];
        foreach ($result['Reservations'] as $reservation) {
            foreach ($reservation['Instances'] as $instance) {
                $instances[] = [
                    'id' => $instance['InstanceId'],
                    'type' => $instance['InstanceType'],
                    'state' => $instance['State']['Name'],
                    'vpcId' => $instance['VpcId'] ?? null,
                    'subnetId' => $instance['SubnetId'] ?? null,
                    'publicIp' => $instance['PublicIpAddress'] ?? null,
                ];
            }
        }

        return $instances;
    }

    // Lambda Functions
    public function listLambdaFunctions(): array
    {
        $result = $this->lambda->listFunctions();
        return $result['Functions'] ?? [];
    }

    public function invokeLambda(string $functionName, array $payload): array
    {
        $result = $this->lambda->invoke([
            'FunctionName' => $functionName,
            'Payload' => json_encode($payload),
        ]);
        return json_decode($result['Payload']->getContents(), true);
    }

    // DynamoDB
    public function listDynamoDbTables(): array
    {
        $result = $this->dynamoDb->listTables();
        return $result['TableNames'] ?? [];
    }

    public function getDynamoDbItem(string $tableName, array $key): array
    {
        $result = $this->dynamoDb->getItem([
            'TableName' => $tableName,
            'Key' => $key,
        ]);
        return $result['Item'] ?? [];
    }

    public function putDynamoDbItem(string $tableName, array $item): void
    {
        $this->dynamoDb->putItem([
            'TableName' => $tableName,
            'Item' => $item,
        ]);
    }

    // RDS
    public function listRdsInstances(): array
    {
        $result = $this->rds->describeDBInstances();
        $instances = [];
        foreach ($result['DBInstances'] as $instance) {
            $instances[] = [
                'id' => $instance['DBInstanceIdentifier'],
                'engine' => $instance['Engine'],
                'status' => $instance['DBInstanceStatus'],
                'endpoint' => $instance['Endpoint']['Address'] ?? null,
            ];
        }
        return $instances;
    }

    // CloudWatch
    public function getCloudWatchMetrics(string $namespace, string $metricName, int $period = 3600): array
    {
        $result = $this->cloudWatch->getMetricStatistics([
            'Namespace' => $namespace,
            'MetricName' => $metricName,
            'StartTime' => now()->subHours(1)->toIso8601String(),
            'EndTime' => now()->toIso8601String(),
            'Period' => $period,
            'Statistics' => ['Average', 'Maximum', 'Minimum'],
        ]);
        return $result['Datapoints'] ?? [];
    }

    public function putCloudWatchMetric(string $namespace, string $metricName, float $value, array $dimensions = []): void
    {
        $this->cloudWatch->putMetricData([
            'Namespace' => $namespace,
            'MetricData' => [
                [
                    'MetricName' => $metricName,
                    'Value' => $value,
                    'Dimensions' => $dimensions,
                ],
            ],
        ]);
    }

    // IAM
    public function listIamUsers(): array
    {
        $result = $this->iam->listUsers();
        $users = [];
        foreach ($result['Users'] as $user) {
            $users[] = [
                'userName' => $user['UserName'],
                'userId' => $user['UserId'],
                'arn' => $user['Arn'],
                'createDate' => $user['CreateDate']->format('Y-m-d H:i:s'),
            ];
        }
        return $users;
    }

    public function listIamRoles(): array
    {
        $result = $this->iam->listRoles();
        $roles = [];
        foreach ($result['Roles'] as $role) {
            $roles[] = [
                'roleName' => $role['RoleName'],
                'arn' => $role['Arn'],
            ];
        }
        return $roles;
    }

    // SES (Simple Email Service)
    public function sendEmail(string $to, string $subject, string $body, string $from): ?string
    {
        $result = $this->ses->sendEmail([
            'Source' => $from,
            'Destination' => [
                'ToAddresses' => [$to],
            ],
            'Message' => [
                'Subject' => [
                    'Data' => $subject,
                    'Charset' => 'UTF-8',
                ],
                'Body' => [
                    'Text' => [
                        'Data' => $body,
                        'Charset' => 'UTF-8',
                    ],
                ],
            ],
        ]);
        return $result['MessageId'] ?? null;
    }

    public function listSesIdentities(): array
    {
        $result = $this->ses->listIdentities();
        return $result['Identities'] ?? [];
    }

    // CloudFormation
    public function listCloudFormationStacks(): array
    {
        $result = $this->cloudFormation->listStacks();
        $stacks = [];
        foreach ($result['StackSummaries'] as $stack) {
            $stacks[] = [
                'stackName' => $stack['StackName'],
                'status' => $stack['StackStatus'],
                'creationTime' => $stack['CreationTime']->format('Y-m-d H:i:s'),
            ];
        }
        return $stacks;
    }

    // API Gateway
    public function listApiGateways(): array
    {
        $result = $this->apiGateway->getRestApis();
        $apis = [];
        foreach ($result['items'] as $api) {
            $apis[] = [
                'id' => $api['id'],
                'name' => $api['name'],
                'description' => $api['description'] ?? null,
            ];
        }
        return $apis;
    }

    // CloudFront
    public function listCloudFrontDistributions(): array
    {
        $result = $this->cloudFront->listDistributions();
        $distributions = [];
        if (isset($result['DistributionList']['Items'])) {
            foreach ($result['DistributionList']['Items'] as $distribution) {
                $distributions[] = [
                    'id' => $distribution['Id'],
                    'domainName' => $distribution['DomainName'],
                    'status' => $distribution['Status'],
                ];
            }
        }
        return $distributions;
    }

    // Route53
    public function listRoute53HostedZones(): array
    {
        $result = $this->route53->listHostedZones();
        $zones = [];
        foreach ($result['HostedZones'] as $zone) {
            $zones[] = [
                'id' => $zone['Id'],
                'name' => $zone['Name'],
                'recordCount' => $zone['ResourceRecordSetCount'],
            ];
        }
        return $zones;
    }

    // ECS
    public function listEcsClusters(): array
    {
        $result = $this->ecs->listClusters();
        $clusters = [];
        if (!empty($result['clusterArns'])) {
            $details = $this->ecs->describeClusters(['clusters' => $result['clusterArns']]);
            foreach ($details['clusters'] as $cluster) {
                $clusters[] = [
                    'name' => $cluster['clusterName'],
                    'status' => $cluster['status'],
                    'runningTasksCount' => $cluster['runningTasksCount'] ?? 0,
                ];
            }
        }
        return $clusters;
    }

    // Secrets Manager
    public function listSecrets(): array
    {
        $result = $this->secretsManager->listSecrets();
        $secrets = [];
        foreach ($result['SecretList'] as $secret) {
            $secrets[] = [
                'name' => $secret['Name'],
                'arn' => $secret['ARN'],
                'description' => $secret['Description'] ?? null,
            ];
        }
        return $secrets;
    }

    public function getSecret(string $secretId): ?string
    {
        try {
            $result = $this->secretsManager->getSecretValue(['SecretId' => $secretId]);
            return $result['SecretString'] ?? null;
        } catch (\Exception $e) {
            return null;
        }
    }

    // KMS
    public function listKmsKeys(): array
    {
        $result = $this->kms->listKeys();
        $keys = [];
        foreach ($result['Keys'] as $key) {
            $keys[] = [
                'keyId' => $key['KeyId'],
                'arn' => $key['KeyArn'],
            ];
        }
        return $keys;
    }

    // Cognito
    public function listCognitoUserPools(): array
    {
        $result = $this->cognito->listUserPools(['MaxResults' => 60]);
        $pools = [];
        foreach ($result['UserPools'] as $pool) {
            $pools[] = [
                'id' => $pool['Id'],
                'name' => $pool['Name'],
            ];
        }
        return $pools;
    }

    // Rekognition
    public function detectLabels(string $imagePath): array
    {
        $image = file_get_contents($imagePath);
        $result = $this->rekognition->detectLabels([
            'Image' => [
                'Bytes' => $image,
            ],
            'MaxLabels' => 10,
            'MinConfidence' => 70,
        ]);
        return $result['Labels'] ?? [];
    }

    public function detectFaces(string $imagePath): array
    {
        $image = file_get_contents($imagePath);
        $result = $this->rekognition->detectFaces([
            'Image' => [
                'Bytes' => $image,
            ],
            'Attributes' => ['ALL'],
        ]);
        return $result['FaceDetails'] ?? [];
    }

    // Translate
    public function translateText(string $text, string $sourceLanguage, string $targetLanguage): ?string
    {
        $result = $this->translate->translateText([
            'Text' => $text,
            'SourceLanguageCode' => $sourceLanguage,
            'TargetLanguageCode' => $targetLanguage,
        ]);
        return $result['TranslatedText'] ?? null;
    }

    // Polly
    public function synthesizeSpeech(string $text, string $voiceId = 'Joanna', string $outputFormat = 'mp3'): ?string
    {
        $result = $this->polly->synthesizeSpeech([
            'Text' => $text,
            'VoiceId' => $voiceId,
            'OutputFormat' => $outputFormat,
        ]);
        return base64_encode($result['AudioStream']->getContents());
    }

    // Comprehend
    public function detectSentiment(string $text, string $languageCode = 'en'): array
    {
        $result = $this->comprehend->detectSentiment([
            'Text' => $text,
            'LanguageCode' => $languageCode,
        ]);
        return [
            'sentiment' => $result['Sentiment'] ?? null,
            'sentimentScore' => $result['SentimentScore'] ?? null,
        ];
    }

    public function detectEntities(string $text, string $languageCode = 'en'): array
    {
        $result = $this->comprehend->detectEntities([
            'Text' => $text,
            'LanguageCode' => $languageCode,
        ]);
        return $result['Entities'] ?? [];
    }

    // Textract
    public function detectDocumentText(string $documentPath): array
    {
        $document = file_get_contents($documentPath);
        $result = $this->textract->detectDocumentText([
            'Document' => [
                'Bytes' => $document,
            ],
        ]);
        return [
            'blocks' => $result['Blocks'] ?? [],
            'text' => $result['Blocks'] ? implode(' ', array_map(function($block) {
                return $block['Text'] ?? '';
            }, array_filter($result['Blocks'], fn($b) => $b['BlockType'] === 'LINE'))) : '',
        ];
    }

    // Transcribe
    public function startTranscriptionJob(string $jobName, string $mediaFileUri, string $languageCode = 'en-US'): ?string
    {
        $result = $this->transcribe->startTranscriptionJob([
            'TranscriptionJobName' => $jobName,
            'Media' => [
                'MediaFileUri' => $mediaFileUri,
            ],
            'MediaFormat' => 'mp3',
            'LanguageCode' => $languageCode,
        ]);
        return $result['TranscriptionJob']['TranscriptionJobName'] ?? null;
    }

    // CloudTrail
    public function listCloudTrailTrails(): array
    {
        $result = $this->cloudTrail->describeTrails();
        $trails = [];
        foreach ($result['trailList'] as $trail) {
            $trails[] = [
                'name' => $trail['Name'],
                's3BucketName' => $trail['S3BucketName'] ?? null,
                'isLogging' => $trail['IsLogging'] ?? false,
            ];
        }
        return $trails;
    }

    // ELB (Elastic Load Balancing)
    public function listLoadBalancers(): array
    {
        $result = $this->elb->describeLoadBalancers();
        $loadBalancers = [];
        foreach ($result['LoadBalancerDescriptions'] as $lb) {
            $loadBalancers[] = [
                'name' => $lb['LoadBalancerName'],
                'dnsName' => $lb['DNSName'],
                'scheme' => $lb['Scheme'],
            ];
        }
        return $loadBalancers;
    }

    // Auto Scaling
    public function listAutoScalingGroups(): array
    {
        $result = $this->autoScaling->describeAutoScalingGroups();
        $groups = [];
        foreach ($result['AutoScalingGroups'] as $group) {
            $groups[] = [
                'name' => $group['AutoScalingGroupName'],
                'minSize' => $group['MinSize'],
                'maxSize' => $group['MaxSize'],
                'desiredCapacity' => $group['DesiredCapacity'],
                'instances' => count($group['Instances']),
            ];
        }
        return $groups;
    }

    // Glacier
    public function listGlacierVaults(): array
    {
        $result = $this->glacier->listVaults();
        $vaults = [];
        foreach ($result['VaultList'] as $vault) {
            $vaults[] = [
                'name' => $vault['VaultName'],
                'arn' => $vault['VaultARN'],
                'creationDate' => $vault['CreationDate'] ?? null,
            ];
        }
        return $vaults;
    }

    // Redshift
    public function listRedshiftClusters(): array
    {
        $result = $this->redshift->describeClusters();
        $clusters = [];
        foreach ($result['Clusters'] as $cluster) {
            $clusters[] = [
                'identifier' => $cluster['ClusterIdentifier'],
                'status' => $cluster['ClusterStatus'],
                'nodeType' => $cluster['NodeType'],
            ];
        }
        return $clusters;
    }

    // ElastiCache
    public function listElastiCacheClusters(): array
    {
        $result = $this->elasticache->describeCacheClusters();
        $clusters = [];
        foreach ($result['CacheClusters'] as $cluster) {
            $clusters[] = [
                'id' => $cluster['CacheClusterId'],
                'status' => $cluster['CacheClusterStatus'],
                'engine' => $cluster['Engine'],
            ];
        }
        return $clusters;
    }

    // Kinesis
    public function listKinesisStreams(): array
    {
        $result = $this->kinesis->listStreams();
        $streams = [];
        foreach ($result['StreamNames'] as $streamName) {
            $streams[] = ['name' => $streamName];
        }
        return $streams;
    }

    public function putKinesisRecord(string $streamName, string $data, string $partitionKey = 'default'): ?string
    {
        $result = $this->kinesis->putRecord([
            'StreamName' => $streamName,
            'Data' => $data,
            'PartitionKey' => $partitionKey,
        ]);
        return $result['SequenceNumber'] ?? null;
    }

    // EventBridge
    public function listEventBridgeRules(): array
    {
        $result = $this->eventBridge->listRules();
        $rules = [];
        foreach ($result['Rules'] as $rule) {
            $rules[] = [
                'name' => $rule['Name'],
                'state' => $rule['State'],
                'description' => $rule['Description'] ?? null,
            ];
        }
        return $rules;
    }

    public function putEventBridgeEvent(string $source, string $detailType, array $detail): ?string
    {
        $result = $this->eventBridge->putEvents([
            'Entries' => [
                [
                    'Source' => $source,
                    'DetailType' => $detailType,
                    'Detail' => json_encode($detail),
                ],
            ],
        ]);
        return $result['Entries'][0]['EventId'] ?? null;
    }

    // Batch
    public function listBatchJobQueues(): array
    {
        $result = $this->batch->describeJobQueues();
        $queues = [];
        foreach ($result['jobQueues'] as $queue) {
            $queues[] = [
                'name' => $queue['jobQueueName'],
                'state' => $queue['state'],
                'priority' => $queue['priority'],
            ];
        }
        return $queues;
    }

    // Lightsail
    public function listLightsailInstances(): array
    {
        $result = $this->lightsail->getInstances();
        $instances = [];
        foreach ($result['instances'] as $instance) {
            $instances[] = [
                'name' => $instance['name'],
                'state' => $instance['state']['name'],
                'blueprintId' => $instance['blueprintId'],
            ];
        }
        return $instances;
    }

    // CodeDeploy
    public function listCodeDeployApplications(): array
    {
        $result = $this->codeDeploy->listApplications();
        return $result['applications'] ?? [];
    }

    // CodePipeline
    public function listCodePipelines(): array
    {
        $result = $this->codePipeline->listPipelines();
        $pipelines = [];
        foreach ($result['pipelines'] as $pipeline) {
            $pipelines[] = [
                'name' => $pipeline['name'],
                'version' => $pipeline['version'] ?? null,
            ];
        }
        return $pipelines;
    }

    // Elasticsearch
    public function listElasticsearchDomains(): array
    {
        $result = $this->elasticsearch->listDomainNames();
        $domains = [];
        foreach ($result['DomainNames'] as $domain) {
            $domains[] = ['name' => $domain['DomainName']];
        }
        return $domains;
    }

    // Additional S3 methods
    public function deleteS3Object(string $bucket, string $key): void
    {
        $this->s3->deleteObject([
            'Bucket' => $bucket,
            'Key' => $key,
        ]);
    }

    public function getS3Object(string $bucket, string $key): ?string
    {
        try {
            $result = $this->s3->getObject([
                'Bucket' => $bucket,
                'Key' => $key,
            ]);
            return $result['Body']->getContents();
        } catch (S3Exception $e) {
            return null;
        }
    }

    // Additional SQS methods
    public function receiveSqsMessages(string $queueUrl, int $maxMessages = 1): array
    {
        $result = $this->sqs->receiveMessage([
            'QueueUrl' => $queueUrl,
            'MaxNumberOfMessages' => $maxMessages,
        ]);
        return $result['Messages'] ?? [];
    }

    // Additional EC2 methods
    public function listVpcs(): array
    {
        $result = $this->ec2->describeVpcs();
        $vpcs = [];
        foreach ($result['Vpcs'] as $vpc) {
            $vpcs[] = [
                'id' => $vpc['VpcId'],
                'cidrBlock' => $vpc['CidrBlock'],
                'state' => $vpc['State'],
            ];
        }
        return $vpcs;
    }

    public function listSecurityGroups(): array
    {
        $result = $this->ec2->describeSecurityGroups();
        $groups = [];
        foreach ($result['SecurityGroups'] as $group) {
            $groups[] = [
                'id' => $group['GroupId'],
                'name' => $group['GroupName'],
                'description' => $group['Description'],
            ];
        }
        return $groups;
    }
}


