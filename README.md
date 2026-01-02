# AWS Services Demo

A comprehensive Laravel application demonstrating integration with various AWS services. This project provides API endpoints to interact with over 40 AWS services including compute, storage, databases, machine learning, and more.

## Features

This demo project includes implementations for the following AWS services:

### Compute Services
- **EC2** - Elastic Compute Cloud (list instances, VPCs, security groups)
- **Lambda** - Serverless functions (list functions, invoke)
- **ECS** - Elastic Container Service (list clusters)
- **Lightsail** - Simplified virtual private servers (list instances)
- **Batch** - Batch computing (list job queues)

### Storage Services
- **S3** - Simple Storage Service (list, upload, download, delete objects)
- **Glacier** - Long-term archival storage (list vaults)
- **EBS** - Elastic Block Store (via EC2)

### Database Services
- **DynamoDB** - NoSQL database (list tables, get/put items)
- **RDS** - Relational Database Service (list instances)
- **Redshift** - Data warehouse (list clusters)
- **ElastiCache** - In-memory caching (list clusters)
- **Elasticsearch** - Search and analytics (list domains)

### Networking & Content Delivery
- **VPC** - Virtual Private Cloud (list VPCs)
- **CloudFront** - Content delivery network (list distributions)
- **Route53** - DNS service (list hosted zones)
- **ELB** - Elastic Load Balancing (list load balancers)
- **API Gateway** - RESTful API management (list APIs)

### Messaging & Notifications
- **SNS** - Simple Notification Service (publish messages)
- **SQS** - Simple Queue Service (send/receive messages)
- **EventBridge** - Event-driven architecture (list rules, put events)
- **Kinesis** - Real-time data streaming (list streams, put records)

### Security & Identity
- **IAM** - Identity and Access Management (list users, roles)
- **Secrets Manager** - Secrets management (list/get secrets)
- **KMS** - Key Management Service (list keys)
- **Cognito** - User authentication (list user pools)
- **CloudTrail** - API logging and auditing (list trails)

### Application Integration
- **Step Functions** - Workflow orchestration (start executions)
- **SES** - Simple Email Service (send emails, list identities)
- **SSM** - Systems Manager (get parameters)

### Monitoring & Management
- **CloudWatch** - Monitoring and observability (get/put metrics)
- **CloudFormation** - Infrastructure as code (list stacks)
- **Auto Scaling** - Automatic scaling (list groups)
- **CodeDeploy** - Application deployment (list applications)
- **CodePipeline** - CI/CD pipelines (list pipelines)

### Machine Learning & AI
- **Rekognition** - Image and video analysis (detect labels, faces)
- **Translate** - Language translation (translate text)
- **Polly** - Text-to-speech (synthesize speech)
- **Comprehend** - Natural language processing (detect sentiment, entities)
- **Textract** - Document text extraction (detect document text)
- **Transcribe** - Speech-to-text (start transcription jobs)

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd aws-services-demo
```

2. Install dependencies:
```bash
composer install
```

3. Copy environment file:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Configure AWS credentials in `.env`:
```env
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
```

6. Run migrations (if needed):
```bash
php artisan migrate
```

7. Start the development server:
```bash
php artisan serve
```

## API Endpoints

All endpoints are prefixed with `/api/aws/`. Here are the available endpoints:

### S3
- `GET /api/aws/s3/objects?bucket=bucket-name` - List objects
- `POST /api/aws/s3/objects` - Upload object (body: bucket, key, body)
- `GET /api/aws/s3/objects/get?bucket=bucket-name&key=object-key` - Get object
- `DELETE /api/aws/s3/objects?bucket=bucket-name&key=object-key` - Delete object

### EC2
- `GET /api/aws/ec2/instances` - List EC2 instances
- `GET /api/aws/ec2/vpcs` - List VPCs
- `GET /api/aws/ec2/security-groups` - List security groups

### Lambda
- `GET /api/aws/lambda/functions` - List Lambda functions
- `POST /api/aws/lambda/invoke` - Invoke function (body: functionName, payload)

### DynamoDB
- `GET /api/aws/dynamodb/tables` - List tables
- `GET /api/aws/dynamodb/item?tableName=table&key={...}` - Get item
- `POST /api/aws/dynamodb/item` - Put item (body: tableName, item)

### RDS
- `GET /api/aws/rds/instances` - List RDS instances

### CloudWatch
- `GET /api/aws/cloudwatch/metrics?namespace=...&metricName=...&period=3600` - Get metrics
- `POST /api/aws/cloudwatch/metric` - Put metric (body: namespace, metricName, value, dimensions)

### IAM
- `GET /api/aws/iam/users` - List IAM users
- `GET /api/aws/iam/roles` - List IAM roles

### SES
- `POST /api/aws/ses/send-email` - Send email (body: to, subject, body, from)
- `GET /api/aws/ses/identities` - List SES identities

### SNS
- `POST /api/aws/sns/publish` - Publish message (body: topicArn, message)

### SQS
- `POST /api/aws/sqs/send` - Send message (body: queueUrl, messageBody)
- `POST /api/aws/sqs/receive` - Receive messages (body: queueUrl, maxMessages)

### SSM
- `GET /api/aws/ssm/parameter?name=parameter-name` - Get parameter

### Step Functions
- `POST /api/aws/step-functions/start` - Start execution (body: stateMachineArn, input)

### CloudFormation
- `GET /api/aws/cloudformation/stacks` - List stacks

### API Gateway
- `GET /api/aws/apigateway/apis` - List APIs

### CloudFront
- `GET /api/aws/cloudfront/distributions` - List distributions

### Route53
- `GET /api/aws/route53/hosted-zones` - List hosted zones

### ECS
- `GET /api/aws/ecs/clusters` - List clusters

### Secrets Manager
- `GET /api/aws/secrets-manager/secrets` - List secrets
- `GET /api/aws/secrets-manager/secret?secretId=secret-id` - Get secret

### KMS
- `GET /api/aws/kms/keys` - List keys

### Cognito
- `GET /api/aws/cognito/user-pools` - List user pools

### Rekognition
- `POST /api/aws/rekognition/detect-labels` - Detect labels (body: imagePath)
- `POST /api/aws/rekognition/detect-faces` - Detect faces (body: imagePath)

### Translate
- `POST /api/aws/translate/text` - Translate text (body: text, sourceLanguage, targetLanguage)

### Polly
- `POST /api/aws/polly/synthesize` - Synthesize speech (body: text, voiceId, outputFormat)

### Comprehend
- `POST /api/aws/comprehend/sentiment` - Detect sentiment (body: text, languageCode)
- `POST /api/aws/comprehend/entities` - Detect entities (body: text, languageCode)

### Textract
- `POST /api/aws/textract/detect-text` - Detect document text (body: documentPath)

### Transcribe
- `POST /api/aws/transcribe/start-job` - Start transcription job (body: jobName, mediaFileUri, languageCode)

### CloudTrail
- `GET /api/aws/cloudtrail/trails` - List trails

### ELB
- `GET /api/aws/elb/load-balancers` - List load balancers

### Auto Scaling
- `GET /api/aws/autoscaling/groups` - List auto scaling groups

### Glacier
- `GET /api/aws/glacier/vaults` - List vaults

### Redshift
- `GET /api/aws/redshift/clusters` - List clusters

### ElastiCache
- `GET /api/aws/elasticache/clusters` - List clusters

### Kinesis
- `GET /api/aws/kinesis/streams` - List streams
- `POST /api/aws/kinesis/put-record` - Put record (body: streamName, data, partitionKey)

### EventBridge
- `GET /api/aws/eventbridge/rules` - List rules
- `POST /api/aws/eventbridge/put-event` - Put event (body: source, detailType, detail)

### Batch
- `GET /api/aws/batch/job-queues` - List job queues

### Lightsail
- `GET /api/aws/lightsail/instances` - List instances

### CodeDeploy
- `GET /api/aws/codedeploy/applications` - List applications

### CodePipeline
- `GET /api/aws/codepipeline/pipelines` - List pipelines

### Elasticsearch
- `GET /api/aws/elasticsearch/domains` - List domains

## Usage Examples

### List S3 Objects
```bash
curl "http://localhost:8000/api/aws/s3/objects?bucket=my-bucket"
```

### Send Email via SES
```bash
curl -X POST "http://localhost:8000/api/aws/ses/send-email" \
  -H "Content-Type: application/json" \
  -d '{
    "to": "recipient@example.com",
    "subject": "Test Email",
    "body": "This is a test email",
    "from": "sender@example.com"
  }'
```

### Invoke Lambda Function
```bash
curl -X POST "http://localhost:8000/api/aws/lambda/invoke" \
  -H "Content-Type: application/json" \
  -d '{
    "functionName": "my-function",
    "payload": {"key": "value"}
  }'
```

### Detect Sentiment with Comprehend
```bash
curl -X POST "http://localhost:8000/api/aws/comprehend/sentiment" \
  -H "Content-Type: application/json" \
  -d '{
    "text": "I love this product!",
    "languageCode": "en"
  }'
```

## Requirements

- PHP 7.3 or higher
- Laravel 8.x
- AWS SDK for PHP (included via Composer)
- Valid AWS credentials with appropriate permissions

## Security Note

⚠️ **Important**: This is a demo project. In production:
- Never expose AWS credentials in client-side code
- Use IAM roles with least privilege principle
- Implement proper authentication and authorization
- Validate and sanitize all inputs
- Use environment variables for sensitive data

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
